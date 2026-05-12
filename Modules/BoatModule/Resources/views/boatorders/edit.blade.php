@extends('layouts.app')
@section('title', 'Edit '.$product_name.' Order')
@section('content')
    @php
        $userTz = auth()->user()->timezone ?? config('app.timezone');
    @endphp

    <div class="container edit-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif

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
                                Edit {{$product_name}} Order ID: BO{{$data->order_id}}
                                : {{ $data->mfg. ' '.$data->year.' '. $data->model }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="schedule-tab" data-toggle="tab" href="#schedule" role="tab"
                               aria-controls="schedule" aria-selected="false">Schedule</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="invoice-tab" data-toggle="tab" href="#invoice" role="tab"
                               aria-controls="invoice" aria-selected="false">Invoice</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="documents-tab" data-toggle="tab" href="#documents" role="tab"
                               aria-controls="documents" aria-selected="false">Documents</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="received-tab" data-toggle="tab" href="#received" role="tab"
                               aria-controls="received" aria-selected="false">Received</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="customer-tab" data-toggle="tab" href="#customer" role="tab"
                               aria-controls="customer" aria-selected="false">Customer</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="marketplacemedia-tab" data-toggle="tab" href="#marketplacemedia"
                               role="tab"
                               aria-controls="marketplacemedia" aria-selected="false">Marketplace Media</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="generalnotes-tab" data-toggle="tab" href="#generalnotes" role="tab"
                               aria-controls="generalnotes" aria-selected="false">General Notes</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="service-tab" data-toggle="tab" href="#service" role="tab"
                               aria-controls="shipping" aria-selected="false">Svc Comm <?php if (@$servicecoms) {
                                    echo "<span id='servicecount'>(" . count(@$servicecoms) . ")</span>";
                                } ?></a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="agreement-tab" data-toggle="tab" data-tab-group="tabuser" href="#agreement"
                               role="tab"
                               aria-controls="agreement" aria-selected="false">Boat Agreement</a>
                        </li>

                        <li class="nav-item back float-right1">
                            <?php if (@$_GET[ 'target' ] == "marketplace"){
                                $route = "marketplace.index"; ?> <a class="btn btn-primary back_button black-btn"
                                                                    href="{{ route($route) }}">Back</a> <?php } else{ ?>
                            <button class="btn btn-primary back_button black-btn btn-main"
                                    onclick="history.go(-1); return false;"> <?php } ?>

                                    <!--                            <a class="btn btn-primary back_button" href="{{ route('product-orders.index') }}">Back</a>-->
                                {{--                            <a class="btn btn-primary back_button" href="{{ route('boat-orders.index') }}">Back</a>--}}

                                Back
                            </button>
                        </li>
                        @can('marketplace-boat')
                                <?php if ($boat->mfg_status == "Shipped" || $boat->mfg_status == "Received" || $boat->mfg_status == "Delivered") { ?>
                            <li class="nav-item" id="marketplace-inner">

                                    <?php if ($inmarket == 1){ ?>
                                <input id="marketplace" type="checkbox" checked data-toggle="toggle"
                                       data-off="Add To Marketplace" data-on="Remove From Marketplace"
                                       data-offstyle="success" data-onstyle="danger" data-width="260" data-height="37">
                                <?php }else{ ?>
                                <input id="marketplace" type="checkbox" data-toggle="toggle"
                                       data-off="Add To Marketplace" data-on="Remove From Marketplace"
                                       data-offstyle="success" data-onstyle="danger" data-width="260" data-height="37">
                                <?php } ?>
                            </li>
                            <?php } ?>
                        @endcan
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <button class="scroll1" onclick="tobottom()"><i class="fa fa-angle-down"></i></button>
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <form enctype="multipart/form-data" class="form-post" method="post" name=""
                                  action="{{ route('product-orders.update',$data->order_id) }}" id="formboat">
                                {{ method_field('PUT') }}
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
                                    <div class="col-md-4">
                                        <b>{{config('labels.engine_label')}}</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="{{ @$data->engine_no }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <b>{{config('labels.hull_label')}}</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="{{ @$data->hull_id }}" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <b>{{config('labels.trailer_label')}}</b>
                                        <div class="form-group">
                                            <input type="text" class="form-control" value="{{ @$data->trailer_id }}" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                        <?php
                                        $disabled = '';
                                        if ($data->mfg_status != 'Drafted' || $data->mfg_status != 'Ordered' || $data->mfg_status != 'Ordered (A)' || $data->mfg_status != 'PreProduction') {
                                            $disabled = 'disabled';
                                        }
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
                                    <div class="col-md-3">

                                        <div class="form-group" >
                                            <b>Shipping Address</b> <input type="text" class="form-control" value="{{$shipping_name}}" disabled>
                                        </div>
                                    </div>
                                    @if(in_array('dealer-price',$allowedpermissions))
                                        <div class="col-md-1">

                                            <div class="form-group" >
                                                <b>DC</b> <input type="checkbox" class="form-control" value=""
                                                                 name="dealer_cost" id="dealer_cost">
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                    <?php if ($data->mfg_status == "PreProduction") { ?>
                                <div class="form-group mb-3">
                                    <label for="name"><strong>Mfg Status</strong></label>
                                    <select name="mfg_status" class="form-control" id="sel1">
                                        <option value="">Mfg Status</option>

                                        <option value="PreProduction (C)">
                                            PreProduction (C)
                                        </option>
                                    </select>

                                    <div id="popup1" class="overlay">
                                        <div class="popup">
                                            <h2>Warning:</h2>

                                            <div class="content">
                                                TITLE OF GOODS - Shall not pass to the dealer until payment is received
                                                in full.<br/>
                                                The {{$product_name}} model, trailer, and/or engine cannot be changed within 1 month
                                                of the spray date.<br/>
                                                Approved changes after confirmed will incur a $1250.00 charge per
                                                change.<br/>
                                                Balance payment is required<br/>
                                                All shipments of {{$product_name}} and/or Trailer are made EXW "Ex-Works" from USA
                                                Factory.<br/>
                                            </div>
                                            <button class="close" id="closeok">OK</button>
                                            <button class="close"  id="closecancel">
                                                Cancel
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <?php } ?>

                                    <?php


                                if (($data->mfg_status == 'Drafted' || $data->mfg_status == 'Ordered' || $data->mfg_status == 'Ordered (A)' || $data->mfg_status == 'PreProduction') && count($confirmation) == 0) {
                                    ?>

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
                                                $show_model_clip_images = '<span><a id="show-image-model-slider" data-item-id="'.$points['id'].'"><i class="fas fa-paperclip"></i></a></span>';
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
                                                <td style="display: none" id="dealer_column"><b>Dealer Price</b></td>
                                                <td><strong>Retail Price</strong></td>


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
                                                             $show_clip_images = '<span><a id="show-image-slider" data-item-id="'.$desc->id.'"><i class="fas fa-paperclip"></i></a></span>';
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

                                                        $child_product = '<a href="#" id="add-item-new" data-item-id="' . $desc->id . '" title="View/Edit Child Order" class="' . $points[ 'id' ] . '"><i  class="fa">&#xf013;</i></a>';

                                                        /*if (strpos($desc->description, 'No Trailer') === false &&  $child_order == 1) {*/
                                                        if (strpos($desc->description, 'No Trailer') === false) {

                                                            $viewchild = '<span>' . $child_product . '</span>';
                                                        }

                                                    }

                                                    ?>
                                                <tr class="data-row" id="{{$desc->id}}">
                                                    <td>
                                                        <input @if(count($filtered) == 0) required
                                                               @endif data-id="{{ $points['id'] }}" type="checkbox"
                                                               class="check_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if((is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) || $parent_model_options_id == $model_option_id) checked @endif>
                                                    </td>
                                                    <td>{{ $desc->description  }} <?php echo htmlspecialchars_decode($show_clip_images) ?><?php echo htmlspecialchars_decode($viewchild) ?> @if(!empty($desc->solid_color))
                                                            <span  class="colorsolid" style="background-color:{{ $desc->solid_color }};" data-color="{{ $desc->description }}"></span>
                                                        @endif</td>
                                                    <td>{{ $desc->part_number }}</td>
                                                    <td>{{ round($takePercent, 1) }}</td>

                                                    <td class="text-right" id="dealer_column">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td class="text-right"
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
                                                    <td>
                                                        <input type="checkbox" class="check1or0_{{$points['id']}}"
                                                               id="{{$desc->id}}"
                                                               value="{{$desc->id}}" name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked @endif>
                                                    </td>
                                                    <td>{{ $desc->description }}  <?php echo htmlspecialchars_decode($show_clip_images) ?> @if(!empty($desc->solid_color))
                                                            <span  class="colorsolid" style="background-color:{{ $desc->solid_color }};" data-color="{{ $desc->description }}"></span>
                                                        @endif</td>
                                                    <td>{{ $desc->part_number }}</td>
                                                    <td>{{ round($takePercent, 1) }}</td>

                                                    <td class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td class="text-right">
                                                        ${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                                </tr>
                                                    <?php
                                                }
                                                    $position3 = strpos($points[ 'name' ], $select0OrMore);
                                                if ($position3 == true) {
                                                    ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" class="check0ormore_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked @endif>
                                                    </td>
                                                    <td>{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?> @if(!empty($desc->solid_color))
                                                            <span  class="colorsolid" style="background-color:{{ $desc->solid_color }};" data-color="{{ $desc->description }}"></span>
                                                        @endif</td>
                                                    <td>{{ $desc->part_number }}</td>
                                                    <td>{{ round($takePercent, 1) }}</td>

                                                    <td class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td class="text-right"
                                                    >${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                                </tr>
                                                    <?php
                                                }
                                                    $position4 = strpos($points[ 'name' ], $selectAtLeastOne);
                                                if ($position4 == true) {
                                                    ?>
                                                <tr>
                                                    <td>
                                                        <input @if(count($filtered) == 0) required
                                                               @endif type="checkbox"
                                                               class="checkAtLeastOne_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked @endif>
                                                    </td>
                                                    <td>{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?> @if(!empty($desc->solid_color))
                                                            <span  class="colorsolid" style="background-color:{{ $desc->solid_color }};" data-color="{{ $desc->description }}"></span>
                                                        @endif</td>
                                                    <td>{{ $desc->part_number }}</td>
                                                    <td>{{ round($takePercent, 1) }}</td>

                                                    <td class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td class="text-right"
                                                    >${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                                </tr>
                                                    <?php
                                                }
                                                    $position5 = strpos($points[ 'name' ], $mustSelectAll);
                                                if ($position5 == true) {
                                                    ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox"
                                                               class="checkSelectAll_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked
                                                               @else required @endif>
                                                    </td>
                                                    <td>{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?> @if(!empty($desc->solid_color))
                                                            <span  class="colorsolid" style="background-color:{{ $desc->solid_color }};" data-color="{{ $desc->description }}"></span>
                                                        @endif</td>
                                                    <td>{{ $desc->part_number }}</td>
                                                    <td>{{ round($takePercent, 1) }}</td>

                                                    <td class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td class="text-right"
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
                                                <th colspan="4" height="15px"></th>
                                            </tr>
                                            <tr>
                                                <th id="header_custom" colspan="6">Miscellaneous Items</th>
                                            </tr>
                                            </thead>
                                            <tr>
                                                <td></td>
                                                <td><strong>Description</strong></td>
                                                <td><strong>Part Number</strong></td>
                                                <td><strong>Take%</strong></td>
                                                <td style="display: none" id="dealer_column"><strong>Dealer
                                                        Price</strong></td>
                                                <td class=""><strong>Retail
                                                        Price</strong></td>

                                            </tr>
                                            @foreach($customboatitems as $customboatitem)
                                                <tr class="data-row row1" data-id="{{@$customboatitem->id}}"
                                                    id="specs_{{@$customboatitem->id}}">
                                                    <td class="align-middle">
                                                        <a href="javascript:;" id="edit-miscellaneous-item"
                                                           {{--data-toggle="modal" data-target=""--}}
                                                           data-item-id="{{@$customboatitem->id}}"
                                                           title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>&nbsp;&nbsp;&nbsp;
                                                        <a id="delete-custom-item"
                                                           data-item-id="{{@$customboatitem->id}}"
                                                           title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </td>

                                                    <td class="align-middle description">{{@$customboatitem->description}}</td>
                                                    <td class="align-middle part">{{@$customboatitem->part_number}}</td>
                                                    <td><strong>&nbsp;</strong></td>
                                                    <td style="display: none;" class=""
                                                        id="dealer_column">&nbsp;
                                                    </td>
                                                    <td class="align-middle dealer text-right">
                                                        ${{number_format((float)@$customboatitem->price,2,'.',',')}}</td>


                                                </tr>

                                        @endforeach

                                    </table>
                                </div>
                                <?php } if (($data->mfg_status != 'Drafted' && $data->mfg_status != 'Ordered' && $data->mfg_status != 'Ordered (A)' && $data->mfg_status != 'PreProduction') && count($confirmation) > 0) { ?>

                                <div class="text-center">Important Notice: Your order might not exactly look like the options selected below, please refer to Documents Tab > Confirmation Doc for the final version of your Order.
                                </div>
                                <?php } if ($data->mfg_status != 'Drafted' && $data->mfg_status != 'Ordered' && $data->mfg_status != 'Ordered (A)') { ?>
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
                                                $show_model_clip_images = '<span><a id="show-image-model-slider" data-item-id="'.$points['id'].'"><i class="fas fa-paperclip"></i></a></span>';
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
                                                <td><strong>Retail Price</strong></td>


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
                                                             $show_clip_images = '<span><a id="show-image-slider" data-item-id="'.$desc->id.'"><i class="fas fa-paperclip"></i></a></span>';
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

                                                        $child_product = '<a href="#" id="add-item-new" data-item-id="' . $desc->id . '" title="View/Edit Child Order" class="' . $points[ 'id' ] . '"><i class="fa">&#xf013;</i></a>';

                                                        /*if (strpos($desc->description, 'No Trailer') === false &&  $child_order == 1) {*/
                                                        if (strpos($desc->description, 'No Trailer') === false) {

                                                            $viewchild = '<span>' . $child_product . '</span>';
                                                        }

                                                    }

                                                    ?>
                                                <tr class="data-row" id="{{$desc->id}}">
                                                    <td>
                                                        <input @if(count($filtered) == 0) required
                                                               @endif data-id="{{ $points['id'] }}" type="checkbox"
                                                               class="check_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if((is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) || $parent_model_options_id == $model_option_id) checked
                                                               @endif disabled>
                                                    </td>
                                                    <td>{{ $desc->description  }} <?php echo htmlspecialchars_decode($show_clip_images) ?><?php echo htmlspecialchars_decode($viewchild) ?></td>
                                                    <td>{{ $desc->part_number }}</td>
                                                    <td>{{ round($takePercent, 1) }}</td>

                                                    <td class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td class="text-right"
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
                                                    <td>
                                                        <input type="checkbox" class="check1or0_{{$points['id']}}"
                                                               id="{{$desc->id}}"
                                                               value="{{$desc->id}}" name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked
                                                               @endif disabled>
                                                    </td>
                                                    <td>{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?></td>
                                                    <td>{{ $desc->part_number }}</td>
                                                    <td>{{ round($takePercent, 1) }}</td>

                                                    <td class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td class="text-right">
                                                        ${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                                </tr>
                                                    <?php
                                                }
                                                    $position3 = strpos($points[ 'name' ], $select0OrMore);
                                                if ($position3 == true) {
                                                    ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" class="check0ormore_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked
                                                               @endif disabled>
                                                    </td>
                                                    <td>{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?></td>
                                                    <td>{{ $desc->part_number }}</td>
                                                    <td>{{ round($takePercent, 1) }}</td>

                                                    <td class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td class="text-right"
                                                    >${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                                </tr>
                                                    <?php
                                                }
                                                    $position4 = strpos($points[ 'name' ], $selectAtLeastOne);
                                                if ($position4 == true) {
                                                    ?>
                                                <tr>
                                                    <td>
                                                        <input @if(count($filtered) == 0) required
                                                               @endif type="checkbox"
                                                               class="checkAtLeastOne_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked
                                                               @endif disabled>
                                                    </td>
                                                    <td>{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?></td>
                                                    <td>{{ $desc->part_number }}</td>
                                                    <td>{{ round($takePercent, 1) }}</td>

                                                    <td class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td class="text-right"
                                                    >${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                                </tr>
                                                    <?php
                                                }
                                                    $position5 = strpos($points[ 'name' ], $mustSelectAll);
                                                if ($position5 == true) {
                                                    ?>
                                                <tr>
                                                    <td>
                                                        <input type="checkbox"
                                                               class="checkSelectAll_{{$points['id']}}"
                                                               id="{{$desc->id}}" value="{{$desc->id}}"
                                                               name="userselect[]"
                                                               @if(is_array($userselectedoptions) && in_array($desc->id, $userselectedoptions)) checked
                                                               @else required @endif disabled>
                                                    </td>
                                                    <td>{{ $desc->description }} <?php echo htmlspecialchars_decode($show_clip_images) ?></td>
                                                    <td>{{ $desc->part_number }}</td>
                                                    <td>{{ round($takePercent, 1) }}</td>

                                                    <td class="text-right" id="dealer_column"
                                                        style="display: none;">
                                                        ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                                    <td class="text-right"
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
                                                <th colspan="4"  height="15px"></th>
                                            </tr>
                                            <tr>
                                                <th id="header_custom" colspan="6">Miscellaneous Items</th>
                                            </tr>
                                            </thead>
                                            <tr>
                                                <td></td>
                                                <td><strong>Description</strong></td>
                                                <td><strong>Part Number</strong></td>
                                                <td><strong>Take%</strong></td>
                                                <td style="display: none" id="dealer_column"><strong>Dealer
                                                        Price</strong></td>
                                                <td class=""><strong>Retail
                                                        Price</strong></td>

                                            </tr>

                                            @foreach($customboatitems as $customboatitem)
                                                <tr class="data-row row1" data-id="{{@$customboatitem->id}}"
                                                    id="specs_{{@$customboatitem->id}}">
                                                    <td class="align-middle">
                                                        <a href="javascript:;" id="edit-miscellaneous-item"
                                                           {{--data-toggle="modal" data-target=""--}}
                                                           data-item-id="{{@$customboatitem->id}}"
                                                           title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>&nbsp;&nbsp;&nbsp;
                                                        <a id="delete-custom-item"
                                                           data-item-id="{{@$customboatitem->id}}"
                                                           title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </td>

                                                    <td class="align-middle description">{{@$customboatitem->description}}</td>
                                                    <td class="align-middle part">{{@$customboatitem->part_number}}</td>
                                                    <td><strong>&nbsp;</strong></td>
                                                    <td style="display: none;" class=""
                                                        id="dealer_column">&nbsp;
                                                    </td>
                                                    <td class="align-middle dealer text-right">
                                                        ${{number_format((float)@$customboatitem->price,2,'.',',')}}</td>


                                                </tr>

                                        @endforeach

                                    </table>
                                </div>

                                    <?php
                                }

                                if (($data->mfg_status == 'Drafted' || $data->mfg_status == 'Ordered' || $data->mfg_status == 'Ordered (A)') && count($confirmation) == 0) {
                                    ?>
                                @if($data->status == 0)
                                    <div class="text-center"> <span class="btn black-btn"
                                                                    id="add_custom">Add Custom</span>
                                    </div>
                                    <br/>
                                    <div class="text-center">
                                        <button formnovalidate type="submit" class="btn green-btn"
                                                name="action" value="later">
                                            Save
                                        </button>
                                        <button formnovalidate type="submit" class="btn green-btn"
                                                name="action" value="draft_stay">
                                            Save and Close
                                        </button>
                                        <button type="submit" class="btn green-btn " name="action" value="save"
                                                id="saveboat">
                                            Submit
                                        </button>

                                        <a href="{{ route('product-orders.index') }}"
                                           class="btn red-btn"
                                           id="cancel">Cancel</a>
                                    </div>
                                @else
                                    <div class="text-center"> <span class="btn black-btn"
                                                                    id="add_custom">Add Custom</span>
                                    </div>
                                    <br/>
                                    <div class="text-center">
                                        <button type="submit" class="btn green-btn" name="action" value="stay"
                                                id="">
                                            Save
                                        </button>
                                        <button type="submit" class="btn green-btn" name="action" value="save"
                                                id="saveboat">
                                            Save and Close
                                        </button>
                                        <a href="{{ route('product-orders.index') }}"
                                           class="btn red-btn"
                                           id="cancel">Cancel</a>
                                    </div>
                                @endif

                                <?php } elseif($data->mfg_status != 'Drafted' || $data->mfg_status != 'Ordered' || $data->mfg_status != 'Ordered (A)' || $data->mfg_status != 'PreProduction') { ?>

                                <div class="text-center"> <span class="btn black-btn"
                                                                id="add_custom">Add Custom</span>
                                </div>
                                <br/>
                                <?php } if ($data->mfg_status == "PreProduction") { ?>


                                <div class="text-center">

                                    {{--                                            <button type="submit" class="btn btn-warning " name="action" value="pre"--}}
                                    {{--                                                    id="">--}}
                                    {{--                                                Save--}}
                                    {{--                                            </button>--}}
                                    <button type="submit" class="btn green-btn" name="action" value="stay" id="action2">
                                        Save
                                    </button>
                                    <button type="button" class="btn green-btn " name="actions" value="pre"
                                            id="action2" id="saveboat">
                                        Save and Close
                                    </button>

                                    <a href="{{ route('product-orders.index') }}"
                                       class="btn red-btn"
                                       id="cancel">Cancel</a>
                                </div>
                                @if($data->status == 1)
                                    <input type="hidden" id="action" name="action"/>
                                @endif
                                <?php } ?>


                            </form>


                        </div>
                        <div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="schedule-tab">

                            @foreach($ordersh as $order)
                                {!! Form::model($order, ['route' => ['product-orders.updateschedule', $order->order_id], 'method'=>'POST','id'=>'editschedule'],array('class' => 'form-inline')) !!}


                                <div class="row">
                                    <div class="col-sm-4">
                                        <h1 class="tagline">{{$product_name}}</h1>


                                        <div class="form-group">
                                            <label for="name"><strong>Pre Prod Conf Date</strong> <span id="confdate">&#9432;</span></label>
                                            <div class='input-group date' id="planned_pre_prod">
                                                <input type='datetime-local' name="planned_pre_prod" id='planned_pre_prod'
                                                       class="form-control"
                                                       value="<?php if (preg_match("/[1-9]/", $order->planned_pre_prod)) {
                               echo date("Y-m-d\TH:i", strtotime($order->planned_pre_prod));
                           }?>" disabled/>
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="name"><strong>Planned Pre Prod Date</strong></label>
                                            <input type='date' name="planned_post_prod" id='planned_post_prod'
                                                   class="form-control"
                                                   value="<?php if (preg_match("/[1-9]/", @$order->planned_post_prod)) {
                           echo date("Y-m-d", strtotime(@$order->planned_post_prod));
                       } ?>" disabled/>
                                        </div>


                                        <div class="form-group">
                                            <label for="name"><strong>Est Start Build Date</strong></label>

                                            <div class='input-group' id="est_ship">
                                                <input type='date' name="est_ship" id='est_ship' class="form-control"
                                                       value="<?php if (preg_match("/[1-9]/", $order->est_ship)) {
                               echo date("Y-m-d", strtotime($order->est_ship));
                           }?>" disabled/>

                                            </div>

                                        </div>


                                        <div class="form-group">
                                            <label for="name"><strong>Est Completion Date</strong></label>
                                            <div class='input-group' id="est_completion_date">
                                                <input type='date' name="est_completion_date" id='est_completion_date'
                                                       class="form-control"
                                                       value="<?php if (preg_match("/[1-9]/", $order->est_completion_date)) {
                               echo date("Y-m-d", strtotime($order->est_completion_date));
                           }?>" disabled/>
                                                <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar" id='est_completion_date'></span></span>
                                            </div>
                                        </div>




                                    </div>




                                    <div class="col-sm-4">
                                        <h1 class="tagline">Shipping</h1>


                                        <div class="form-group">
                                            <label for="name"><strong>Port Cut-Off Date</strong></label>

                                            <div class='input-group' id="cutoff">
                                                <input type='date' name="cutoff" id='cutoff' class="form-control"
                                                       value="<?php if (preg_match("/[1-9]/", $order->cutoff_date)) {
                               echo date("Y-m-d", strtotime($order->cutoff_date));
                           } ?>" disabled/>

                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="name"><strong>Shipment Date</strong></label>
                                            <div class='input-group' id="date_shipment">
                                                <input type='date' name="date_shipment" id='date_shipment'
                                                       class="form-control"
                                                       value="<?php if (preg_match("/[1-9]/", $order->shipment_date)) {
                               echo date("Y-m-d", strtotime($order->shipment_date));
                           } ?>" disabled/>

                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="name"><strong>Arrival Date</strong></label>
                                            <div class='input-group' id="date_arrival">
                                                <input type='date' name="date_arrival" id='date_arrival'
                                                       class="form-control"
                                                       value="<?php if (preg_match("/[1-9]/", $order->arrival_date)) {
                               echo date("Y-m-d", strtotime($order->arrival_date));
                           } ?>" disabled/>

                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="name"><strong>Vessel</strong></label>
                                            {!! Form::text('vessel', null, array('placeholder' => 'Vessel','class' => 'form-control', 'id' => 'vessel','disabled')) !!}
                                        </div>


                                        <div class="form-group">
                                            <label for="name"><strong>Port Of Loading</strong></label>
                                            {!! Form::text('loading_port', null, array('placeholder' => 'Port of Loading','class' => 'form-control', 'id' => 'loading_port')) !!}

                                        </div>


                                        <div class="form-group">
                                            <label for="name"><strong>Port of Discharge</strong></label>
                                            {!! Form::text('discharge_port', null, array('placeholder' => 'Port of Discharge','class' => 'form-control', 'id' => 'discharge_port')) !!}
                                        </div>

                                    </div>

                                    <div class="col-sm-4">
                                        <h1 class="tagline">Freight</h1>


                                        <div class="form-group">
                                            <label for="name"><strong>Booking/BOL Number
                                                </strong></label>
                                            <div class="input-group">
                                                {!! Form::text('bolnumber', null, array('placeholder' => 'Booking/BOL Number','class' => 'form-control', 'id' => 'bolnumber', 'disabled')) !!}
                                                <div class="input-group-append">
                                                    <button type="button" class="btn btn-outline-secondary"
                                                            onclick="copyText()"
                                                            aria-expanded="false" name="copy-text">
                                                        Copy
                                                    </button>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="form-group">
                                            <label for="name"><strong>Req Freight Service</strong></label>
                                            {{--{!! Form::text('freight_service', null, array('placeholder' => 'Freight Service','class' => 'form-control', 'id' => 'freight_service')) !!}--}}
                                            <div class="input-group">
                                                <select name="freight_service" class="form-control" id="freight_service">
                                                    <option value="">Select</option>
                                                    @foreach($freights as $freight)

                                                        <option value="{{@$freight['url']}}" {{ ($ordersh[ 0 ]->freight_service == @$freight['url'] ? 'selected' : '') }}>
                                                            {{@$freight['name']}}
                                                        </option>

                                                    @endforeach
                                                </select>
                                                <span class="input-group-addon" id="clear_addon">
                        <a href="#" class="btn btn-outline-secondary" target="_blank" id="track">Track</a>
                    </span>
                                            </div>
                                        </div>

                                        <input type="hidden" value="" class="form-control"
                                               id="freight" name="freight">

                                        <input type='hidden' name="req_ship" id='req_ship' class="form-control"
                                               value=""/>


                                    </div>

                                    <input type="hidden" name="user_id" id="user_id" value="{{$order->user_id}}"/>
                                    <input type="hidden" name="order_id" id="order_id" value="{{$order->order_id}}"/>

                                    <div>

                                        <button name="redirect" value="off" type="submit"
                                                class="btn  update-form-for-admin green-btn" id="update-form">
                                            Submit
                                        </button>
                                        <button name="redirect" value="on" type="submit"
                                                class="btn update-form-for-admin green-btn" id="update-form">
                                            Submit and Close
                                        </button>

                                        <button type="button" class="btn red-btn" id="cancel">Cancel</button>

                                    </div></div>
                                </form>
                            @endforeach

                            <div id="popupconf" class="overlay">
                                <div class="popup">
                                    <h2>Warning:</h2>

                                    <div class="content">
                                        TITLE OF GOODS - Shall not pass to the dealer until payment is received
                                        in full.<br/>
                                        The {{$product_name}} model, trailer, and/or engine cannot be changed within 1 month
                                        of the spray date.<br/>
                                        Approved changes after confirmed will incur a $1250.00 charge per
                                        change.<br/>
                                        Balance payment is required<br/>
                                        All shipments of {{$product_name}} and/or Trailer are made EXW "Ex-Works" from USA
                                        Factory.<br/>
                                    </div>

                                </div>
                            </div>

                        </div>
                        <div class="tab-pane fade" id="invoice" role="tabpanel" aria-labelledby="invoice-tab">
                            <div class="row">
                                <li class="nav-item back back float-right1" style="list-style-type: none;">

                                </li>
                                <div class="col-sm-4">
                                    <div class="">
                                        <div class="user-price-table ">
                                            <table class="table">
                                                <tbody>
                                                <tr>
                                                    <td>Client Name :</td>
                                                    <td>
                                                        <span>{{{ isset(Auth::user()->name) ? Auth::user()->name : Auth::user()->email }}}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>Invoice Date :</td>
                                                    <td>
                                                        <input type='date' name="invoice_date" id='invoice_date'
                                                               class="form-control"
                                                               value="<?php if (preg_match("/[1-9]/",
                                                                   $invoice->created_at)) {
                                                                   echo date("Y-m-d", strtotime($invoice->created_at));
                                                               } ?>" disabled/>
                                                    {{-- <span><?php echo date('d/m/yy');?></span></td>--}}

                                                </tr>
                                                <tr>

                                                    <td>Due Date :</td>
                                                    <td>

                                                        <input type='date' name="invoice_due" id='invoice_due'
                                                               class="form-control"
                                                               value="<?php if (preg_match("/[1-9]/",
                                                                   $invoice->due_at)) {
                                                                   echo date("Y-m-d", strtotime($invoice->due_at));
                                                               } ?>" disabled/>
                                                    {{--  <span><?php echo date('d/m/yy');?></span></td>--}}

                                                </tr>
                                                    <?php if (($invoice->exchange_rate == "" || $invoice->exchange_rate > 0) && (@$preferences->selectcurrency[0] == "USD"  || @$preferences->selectcurrency[1] == "USD")){  ?>
                                                <tr>

                                                    <td>USD Dealer Base Price MFG OPT :</td>
                                                    <td class="text-right" id="upper_total_due">
                                                        ${{number_format((float)$total_amount,2,'.',',')}}
                                                        {{--                                                            ${{$invoice->amount}}--}}
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>USD Additional Item Total :</td>
                                                    <td class="text-right" id="upper_total_due">
                                                        ${{number_format((float)$invoice_items['sum'],2,'.',',')}}
                                                        {{--                                                            ${{$invoice->amount}}--}}
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>USD Total :</td>
                                                    <td class="text-right" id="upper_total_due">
                                                        <b>${{number_format((float)$total_due,2,'.',',')}}</b>
                                                        {{--                                                            ${{$invoice->amount}}--}}
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>USD Deposit :</td>
                                                    <td class="text-right" ><span
                                                            id="balance_amount"> <b>${{number_format((float)$usd_deposit,2,'.',',')}}</b></span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>USD Balance :</td>
                                                    <td class="text-right"><span
                                                            id="balance_amount"><b>${{number_format((float)$balance_amount,2,'.',',')}}</b></span>
                                                    </td>

                                                </tr>
                                                <?php } ?>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                                    <?php if ($invoice->exchange_rate > 0 && isset($preferences)){  ?>


                                <div class="col-sm-4">
                                        <?php if(isset($preferences) && $preferences->selectexchange == 1){ ?>
                                    <table class="table">
                                        <tbody>

                                        <tr>
                                            <td>Exchange Rate :</td>
                                            <td class="text-right">{{number_format((float)$invoice->exchange_rate,2,'.',',')}}</td>
                                        </tr>


                                        </tbody></table>
                                    <?php } ?>
                                    <table class="table userp-table">
                                        <tbody>
                                        <tr>

                                            <td>{{--AUD {{ $order->mfg . ' ' . $order->year.' '. $order->model }} - --}}Base Price</td>
                                            <td>
                                                            <span id="aud_conversion">
                                                                <?php
                                                                    $audbaseprice = ($basedealerprice/$invoice->exchange_rate);
                                                                    if(@$preferences->showtax == 2)
                                                                    {
                                                                        $audbaseprice = ($audbaseprice*100)/(100+10);
                                                                        $audbaseprice = $audbaseprice + ($audbaseprice*0.1);
                                                                    }else{

                                                                        $audbaseprice = $audbaseprice;
                                                                    }

                                                                    // $audbaseprice = ($total_due/$invoice->exchange_rate);


                                                                    ?>
                                                                ${{number_format((float)$audbaseprice,2,'.',',')}}

                                                            </span>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>{{--AUD {{ $order->mfg . ' ' . $order->year.' '. $order->model }} - --}}Manufacturer Options Total</td>
                                            <td>
                                                            <span id="aud_conversion">
                                                                <?php //$aud_con = (($total_due - $price)/$invoice->exchange_rate);

                                                                    $audmanf = (($total_due - $basedealerprice)/$invoice->exchange_rate);
                                                                    if(@$preferences->showtax == 2)
                                                                    {
                                                                        $audmanf = ($audmanf*100)/(100+10);
                                                                        $audmanf = $audmanf + ($audmanf*0.1);
                                                                    }else{

                                                                        $audmanf = $audmanf;
                                                                    }

//$audmanf = (($total_due - $price)/$invoice->exchange_rate);
                                                                    ?>
                                                                ${{number_format((float)$audmanf,2,'.',',')}}

                                                            </span>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>AUD Additional Item Total :</td>
                                            <td id="aud_sub_total">
                                                ${{number_format((float)$audinvoiceitems,2,'.',',')}}
                                                {{--                                                            ${{$invoice->amount}}--}}
                                            </td>

                                        </tr>

                                        </tbody></table>

                                    <table class="table userp-table">
                                        <tbody>
                                        <tr>

                                            <td>AUD Sub Total :</td>
                                            <td id="aud_sub_total">
                                                    <?php

                                                    if(@$preferences->showtax == 2)
                                                    {
                                                        $basepricetotal  = ($audbaseprice*100)/(100+10);
                                                        $optionstotal = ($audmanf*100)/(100+10);
                                                    }else{

                                                        $basepricetotal  = $audbaseprice;
                                                        $optionstotal = $audmanf;
                                                    }



                                                    $sub_total = $basepricetotal+ $optionstotal+$audinvoiceitemgst;  ?>
                                                ${{number_format((float)$sub_total,2,'.',',')}}
                                                {{--                                                            ${{$invoice->amount}}--}}
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>AUD GST :</td>
                                            <td class="text-right">
                                                            <span id="aud_gst">
                                                              <?php

                                                                    if(@$preferences->showtax == 2)
                                                                    {
                                                                        $audinvoiceitemgst = $audinvoiceitems -$audinvoiceitemgst;
                                                                    }else{

                                                                        $audinvoiceitemgst = $aud_gstamount;
                                                                    }

                                                                    $aud_gst = ($basepricetotal+ $optionstotal) * 0.1;

                                                                    $aud_gst = $aud_gst+$audinvoiceitemgst;
                                                                    ?>
                                                                ${{number_format((float)$aud_gst,2,'.',',')}}
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>
                                        <tr>

                                        <tr>

                                            <td>AUD Total :</td>
                                            <td class="text-right">
                                                            <span id="aud_gst">
                                                                <?php   $aud_final = $sub_total + $aud_gst;  ?>
                                                                <b>${{number_format((float)$aud_final,2,'.',',')}}</b>
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>AUD Deposit :</td>
                                            <td class="text-right">
                                                            <span id="aud_deposit">
                                                                ${{number_format((float)$aud_diposit,2,'.',',')}}
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>
                                        <tr>

                                            <td>AUD Balance :</td>
                                            <td class="text-right">
                                                            <span id="aud_total">
                                                                <?php //$aud_con = ($total_due/$invoice->exchange_rate + $audinvoiceitems);
                                                                    //$aud_gst = ($total_due/$invoice->exchange_rate + $audinvoiceitems) * 0.1;
                                                                    $aud_total = $sub_total + $aud_gst - $aud_diposit;
                                                                    ?>
                                                                ${{number_format((float)$aud_total,2,'.',',')}}
                                                                {{--                                                                ${{ $totalDue }}--}}
                                                                {{--                                                                ${{$balance_amount}}--}}
                                                            </span>
                                            </td>

                                        </tr>
                                        </tbody>

                                    </table>
                                </div>
                                <?php } ?>
                                <div class="col-sm-4">
                                    <div>


                                        @if(isset($dcinvoicepref) && $preferences != "" && $dcinvoicepref->share_dc == 1)
                                            <a class="btn green-btn" id="invoicepdfshow"
                                               href="#">DC Invoice</a>

                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="col-sm-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <p><?php $statuspaid = $balance_amount <= 0 ? "PAID" : "UNPAID"; ?>
                                                   <?php if ($statuspaid == "PAID"){ ?>
                                                <span class="paid">{{$statuspaid}}</span>
                                                <?php } if ($statuspaid == "UNPAID"){ ?>
                                                <span class="unpaid">{{$statuspaid}}</span>
                                                <?php } ?>
                                            </p>

                                            <h3>Invoice Items</h3>
                                            <table class="table invoice_items" width="100%">
                                                <thead>
                                                <tr>
                                                    <th scope="col" width="3%">#</th>
                                                    <th scope="col" width="80%">Description</th>
                                                    <th scope="col" width="10%">Amount</th>
                                                        <?php if(isset($preferences) && @$preferences->showcurrency == 1){ ?>     <th scope="col" width="7%">Currency</th> <?php } ?>
                                                    {{--<th scope="col" width="10">Taxed</th>--}}
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td>{{$boat->order_id}}</td>
                                                    <td>{{ $data->mfg. ' '.$data->year.' '. $data->model }}</td>

                                                    <td class="text-right">
                                                        ${{number_format((float)$total_amount,2,'.',',')}}</td>
                                                        <?php if(isset($preferences) && @$preferences->showcurrency == 1){ ?>           <td>USD</td><?php } ?>

                                                </tr>
                                                @foreach($invoice_items['items'] as $invoice_item)
                                                    <tr>
                                                        <td></td>
                                                        <td>{{ $invoice_item->description }}</td>

                                                        <td class="text-right">
                                                            ${{number_format((float)$invoice_item->final_amount,2,'.',',')}}</td>
                                                            <?php if(isset($preferences) && @$preferences->showcurrency == 1){ ?>        <td>{{strtoupper($invoice_item->currency)}}</td><?php } ?>
                                                        {{--<td></td>--}}
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                            <h3>Transactions</h3>
                                            <table class="table" width="100%" id="transaction_details">
                                                <thead>
                                                <tr>
                                                    <th width="23%" scope="col">Date</th>
                                                    <th width="30%" scope="col">Payment Method</th>
                                                    <th width="30%" scope="col">Transaction ID</th>
                                                    <th width="10%" scope="col">Amount</th>
                                                        <?php if(isset($preferences) && @$preferences->showcurrency == 1){ ?>     <th width="7%" scope="col">Currency</th> <?php } ?>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($transactions as $transaction)
                                                    <tr id="trans{{$transaction->id}}">
                                                        @php


                                                            $dateAdded = $transaction->date_added
                                                                ? \Carbon\Carbon::parse($transaction->date_added, 'UTC')->setTimezone($userTz)->format('Y-m-d')
                                                                : '';
                                                        @endphp

                                                        <td class="text-left">{{ $dateAdded }}</td>
                                                        <td>{{$transaction->payment_method}}</td>
                                                        <td>{{$transaction->transaction_id}}</td>
                                                        <td class="text-right">
                                                            ${{number_format((float)$transaction->amount,2,'.',',')}}</td>
                                                            <?php if(isset($preferences) && @$preferences->showcurrency == 1){ ?>        <td>{{strtoupper($transaction->currency)}}</td> <?php } ?>

                                                    </tr>
                                                @endforeach
                                                @foreach($refundtransactions as $transaction)
                                                    <tr id="transrefund{{$transaction->id}}">

                                                        @php

                                                            $createdAt = $transaction->created_at
                                                                ? \Carbon\Carbon::parse($transaction->created_at, 'UTC')->setTimezone($userTz)->format('Y-m-d H:i:s')
                                                                : '';
                                                        @endphp
                                                        <td class="text-left">{{$createdAt}}</td>
                                                        <td>{{$transaction->refund_type}}</td>
                                                        <td>{{$transaction->refundtransaction_id}}</td>
                                                        <td class="text-right">
                                                            -${{number_format((float)$transaction->amount,2,'.',',')}}</td>
                                                            <?php if(isset($preferences) && @$preferences->showcurrency == 1){ ?>        <td>{{strtoupper($transaction->currency)}}</td> <?php } ?>

                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="documents-tab">
                            <ul class="nav nav-tabs" id="myTabList" role="tablist">

                                <li class="nav-item active">
                                    <a class="nav-link active" id="documentation-tab" data-toggle="tab"
                                       href="#documentation" role="tab"
                                       aria-controls="documentation" aria-selected="true">Documentation</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="images-tab" data-toggle="tab" href="#images" role="tab"
                                       aria-controls="images" aria-selected="true">Images</a>
                                </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="documentation" role="tabpanel"
                                     aria-labelledby="documentation-tab">
                                    <table class="table table-bordered">
                                        <thead class="thead-dark">
                                        <tr class="table-primary">
                                            <td>#</td>
                                            <td>Name</td>
                                            <td>Document</td>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <?php $i = 1; ?>
                                        @foreach($documentInAdmin as $document)
                                            <tr>
                                                <td>{{ $i }}</td>
                                                <td>{{ $document->type }}</td>
                                                <td><a target="_blank"
                                                       href="/product/download/{{ $document->id }}">{{ str_replace('_',' ',$document->document )}}</a>
                                                </td>
                                                    <?php $i++; ?>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="tab-pane fade show" id="images" role="tabpanel"
                                     aria-labelledby="images-tab">

                                    <br/>
                                    <div>

                                        <!-- Buttons to choose list or grid view -->
                                        <a class="btnwar btnwarimage2 active" onclick="listImageView()">
                                            <i class="fa fa-bars"></i> List
                                        </a>
                                        <a class="btnwar btnwarimage3" onclick="gridImageView()"><i
                                                class="fa fa-th-large"></i> Grid
                                        </a>
                                    </div>
                                    <div id="attachmentimage-list">
                                        <table class="table table-bordered">
                                            <thead class="thead-dark">
                                            <tr class="table-primary">
                                                <td>#</td>
                                                <td>Description</td>
                                                <td>Download</td>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                <?php $i = 1; ?>
                                            @foreach($imageInAdmin as $document)
                                                <tr>
                                                    <td>{{ $i }}</td>
                                                    <td>{{ $document->description }}</td>
                                                    <td><a target="_blank"
                                                           href="/product/download/{{ $document->id }}">{{ str_replace('_',' ',$document->document )}}</a>
                                                    </td>
                                                        <?php $i++; ?>
                                                </tr>
                                            @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div id="attachmentimage-grid">


                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="received" role="received" aria-labelledby="received-tab">
                            @if($boat->mfg_status == 'Shipped')
                                <h4>{!! $formContents['recieved_heading_label'] ?? "RECEIVED DETAILED $product_name INSPECTION REPORT" !!}</h4>
                                {{--                                @if(!isset($boat_order_received_form))--}}
                                {{--                                    <button class="btn btn-sm btn-primary" id="show_form">Received Form</button>--}}
                                {{--                                @endif--}}
                                <form id="customer_form" class=""
                                      action="{{ url('product-order/customer/'. $boat->order_id) }}" method="post">
                                    <input type="hidden" name="order_id" value="{{ $boat->order_id }}">
                                    {{ method_field('POST') }}
                                    {!! Form::token() !!}

                                    <div class="form-group">
                                        <label for="dealership_name">*{!! $formContents['dealership_name_label'] ?? 'Dealership Name' !!}</label>
                                        <input name="dealership_name" type="text" class="form-control"
                                               id="dealership_name" readonly="readonly"
                                               value="<?php echo \Illuminate\Support\Facades\Auth::user()->name?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="hull_sn">*{!! $formContents['hull_sn_label'] ?? config('labels.hull_label') !!}</label>
                                        <input name="hull_sn" type="text" class="form-control" id="hull_sn"
                                               readonly="readonly" value="{{ $boat->hull_id }}">
                                        @if($boat->hull_id == null)
                                            <small id="emailHelp" class="form-text text-muted text-danger">{{config('labels.hull_label')}} not
                                                available.</small>
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <label for="model_year">*{!! $formContents['model_year_label'] ?? 'Model Year' !!}</label>
                                        <input name="model_year" type="text" class="form-control" id="model_year"
                                               readonly="readonly" value="{{ $boat->year }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="boat_model">*{!! $formContents['boat_model_label'] ?? $product_name .' Model' !!}</label>
                                        <input name="boat_model" type="text" class="form-control" id="boat_model"
                                               readonly="readonly" value="{{ $boat->model }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="today_date">*{!! $formContents['today_date_label'] ?? "Today's Date" !!}</label>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <input name="today_date" type="date" class="form-control"
                                                       id="today_date"
                                                       readonly="readonly" value="<?php echo date('Y-m-d'); ?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="dealer_rep">*{!! $formContents['dealer_rep_label'] ?? "Dealer Rep (Your Name)" !!}</label>
                                        <input name="dealer_rep" type="text" class="form-control" id="dealer_rep"
                                               placeholder="Dealer Rep"
                                               value="{{ isset($boat_order_received_form->dealer_rep)?$boat_order_received_form->dealer_rep:'' }}"
                                               required>
                                    </div>
                                    <div class="form-group">
                                        <label for="date_received_at_dealership">*{!! $formContents['date_received_at_dealership_label'] ?? "Date Received at Dealership" !!}</label>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <input name="date_received_at_dealership" type="date"
                                                       class="form-control"
                                                       id="date_received_at_dealership"
                                                       placeholder="Date Received at Dealership"
                                                       value="{{ isset($boat_order_received_form->date_received_at_dealership)?$boat_order_received_form->date_received_at_dealership:''  }}"
                                                       required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="damage_during_transit">*{!! $formContents['damage_during_transit_label'] ?? "Was there any damage caused during transit?" !!}</label>
                                        <select class="form-control" name="damage_during_transit"
                                                id="damage_during_transit" required>
                                            <option value="">Select</option>
                                            @if(($boat_order_received_form == null))
                                                <option class="Yes">Yes</option>
                                                <option class="No">No</option>
                                            @else
                                                <option
                                                    class="Yes" {{ ($boat_order_received_form->damage_during_transit == 'Yes') ? 'selected="selected"' : '' }}>
                                                    Yes
                                                </option>
                                                <option
                                                    clas="No" {{ ($boat_order_received_form->damage_during_transit == 'No') ? 'selected="selected"' : '' }}>
                                                    No
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="report_tige_logistics">{!! $formContents['report_tige_logistics_label'] ?? "If yes, did you report it to Tige Logistics?" !!}</label>
                                        <select class="form-control" name="report_tige_logistics"
                                                id="report_tige_logistics">
                                            <option value="">Select</option>
                                            @if(($boat_order_received_form == null))
                                                <option class="Yes">Yes</option>
                                                <option class="No">No</option>
                                            @else
                                                <option
                                                    class="Yes" {{ ($boat_order_received_form->report_tige_logistics == 'Yes') ? 'selected="selected"' : '' }}>
                                                    Yes
                                                </option>
                                                <option
                                                    clas="No" {{ ($boat_order_received_form->report_tige_logistics == 'No') ? 'selected="selected"' : '' }}>
                                                    No
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="describe_if_any">{!! $formContents['describe_if_any_label'] ?? "Describe, if any" !!}</label>
                                        <textarea class="form-control" name="describe_if_any" id="describe_if_any"
                                                  placeholder="Describe, If any"
                                                  cols="">{{ isset($boat_order_received_form->describe_if_any) ? $boat_order_received_form->describe_if_any : '' }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="boat_shipped_without">*{!! $formContents['boat_shipped_without_label'] ?? "Are there any parts missing that the $product_name was shipped without, that you were unaware of?" !!}</label>
                                        <select class="form-control" name="boat_shipped_without"
                                                id="boat_shipped_without" required>
                                            <option value="">Select</option>
                                            @if(($boat_order_received_form == null))
                                                <option class="Yes">Yes</option>
                                                <option class="No">No</option>
                                            @else
                                                <option
                                                    class="Yes" {{ ($boat_order_received_form->boat_shipped_without == 'Yes') ? 'selected="selected"' : '' }}>
                                                    Yes
                                                </option>
                                                <option
                                                    clas="No" {{ ($boat_order_received_form->boat_shipped_without == 'No') ? 'selected="selected"' : '' }}>
                                                    No
                                                </option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="missing_parts">{!! $formContents['missing_parts_label'] ?? "If yes, please provide which parts were missing" !!}</label>
                                        <textarea class="form-control" name="missing_parts" id="missing_parts"
                                                  placeholder="If yes, please provide which parts were missing">{{ isset($boat_order_received_form->missing_parts) ? $boat_order_received_form->missing_parts: '' }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="cosmetic_exterior">*{!! $formContents['cosmetic_exterior_label'] ?? "Please list and describe any Cosmetic Exterior Discrepancies" !!}</label>
                                        <textarea class="form-control" name="cosmetic_exterior" id="cosmetic_exterior"
                                                  placeholder="Please list and describe any Cosmetic Exterior Discrepancies"
                                                  required>{{ isset($boat_order_received_form->cosmetic_exterior) ? $boat_order_received_form->cosmetic_exterior: '' }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="cosmetic_interior">*{!! $formContents['cosmetic_interior_label'] ?? "Please list and describe any Cosmetic Interior Discrepancies" !!}</label>
                                        <textarea class="form-control" name="cosmetic_interior" id="cosmetic_interior"
                                                  placeholder="Please list and describe any Cosmetic Interior Discrepancies"
                                                  required>{{ isset($boat_order_received_form->cosmetic_interior) ? $boat_order_received_form->cosmetic_interior: '' }}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label for="component_discrepancies">*{!! $formContents['component_discrepancies_label'] ?? "Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc." !!}</label>
                                        <textarea class="form-control" name="component_discrepancies" required
                                                  id="component_discrepancies"
                                                  placeholder="Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc.)">{{ isset($boat_order_received_form->component_discrepancies) ? $boat_order_received_form->component_discrepancies: '' }}</textarea>
                                    </div>
                                    <br>
                                    <button type="submit" class="btn btn-primary btn-sm">Received</button>
                                </form>
                            @else

                            @endif
                            @if(isset($boat_order_received_form))
                                <div class="form-group">
                                    <label for="dealership_name">*{!! $formContents['dealership_name_label'] ?? 'Dealership Name' !!}</label>
                                    <input name="dealership_name" type="text" class="form-control"
                                           id="dealership_name" readonly="readonly"
                                           value="<?php echo \Illuminate\Support\Facades\Auth::user()->name?>">
                                </div>
                                <div class="form-group">
                                    <label for="hull_sn">*{!! $formContents['hull_sn_label'] ?? config('labels.hull_label') !!}</label>
                                    <input name="hull_sn" type="text" class="form-control" id="hull_sn"
                                           readonly="readonly" value="{{ $boat->hull_id }}">
                                    @if($boat->hull_id == null)
                                        <small id="emailHelp" class="form-text text-muted text-danger">{{config('labels.hull_label')}} not
                                            available.</small>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="model_year">*{!! $formContents['model_year_label'] ?? 'Model Year' !!}</label>
                                    <input name="model_year" type="text" class="form-control" id="model_year"
                                           readonly="readonly" value="{{ $boat->year }}">
                                </div>
                                <div class="form-group">
                                    <label for="boat_model">*{!! $formContents['boat_model_label'] ?? $product_name .' Model' !!}</label>
                                    <input name="boat_model" type="text" class="form-control" id="boat_model"
                                           readonly="readonly" value="{{ $boat->model }}">
                                </div>
                                <div class="form-group">
                                    <label for="today_date">*{!! $formContents['today_date_label'] ?? "Today's Date" !!}</label>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <input name="today_date" type="date" class="form-control" disabled
                                                   id="today_date"
                                                   readonly="readonly" value="<?php echo date('Y-m-d'); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="dealer_rep">*{!! $formContents['dealer_rep_label'] ?? "Dealer Rep (Your Name)" !!}</label>
                                    <input name="dealer_rep" type="text" class="form-control" id="dealer_rep" disabled
                                           placeholder="Dealer Rep"
                                           value="{{ isset($boat_order_received_form->dealer_rep)?$boat_order_received_form->dealer_rep:'' }}"
                                           required>
                                </div>
                                <div class="form-group">
                                    <label for="date_received_at_dealership">*{!! $formContents['date_received_at_dealership_label'] ?? "Date Received at Dealership" !!}</label>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <input name="date_received_at_dealership" type="date" disabled
                                                   class="form-control"
                                                   id="date_received_at_dealership"
                                                   placeholder="Date Received at Dealership"
                                                   value="{{ isset($boat_order_received_form->date_received_at_dealership)?$boat_order_received_form->date_received_at_dealership:''  }}"
                                                   required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="damage_during_transit">*{!! $formContents['damage_during_transit_label'] ?? "Was there any damage caused during transit?" !!}</label>
                                    <select class="form-control" name="damage_during_transit" disabled
                                            id="damage_during_transit" required>
                                        <option value="">Select</option>
                                        @if(($boat_order_received_form == null))
                                            <option class="Yes">Yes</option>
                                            <option class="No">No</option>
                                        @else
                                            <option
                                                class="Yes" {{ ($boat_order_received_form->damage_during_transit == 'Yes') ? 'selected="selected"' : '' }}>
                                                Yes
                                            </option>
                                            <option
                                                clas="No" {{ ($boat_order_received_form->damage_during_transit == 'No') ? 'selected="selected"' : '' }}>
                                                No
                                            </option>
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="report_tige_logistics">{!! $formContents['report_tige_logistics_label'] ?? "If yes, did you report it to Tige Logistics?" !!}</label>
                                    <select class="form-control" name="report_tige_logistics" disabled
                                            id="report_tige_logistics">
                                        <option value="">Select</option>
                                        @if(($boat_order_received_form == null))
                                            <option class="Yes">Yes</option>
                                            <option class="No">No</option>
                                        @else
                                            <option
                                                class="Yes" {{ ($boat_order_received_form->report_tige_logistics == 'Yes') ? 'selected="selected"' : '' }}>
                                                Yes
                                            </option>
                                            <option
                                                clas="No" {{ ($boat_order_received_form->report_tige_logistics == 'No') ? 'selected="selected"' : '' }}>
                                                No
                                            </option>
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="describe_if_any">{!! $formContents['describe_if_any_label'] ?? "Describe, if any" !!}</label>
                                    <textarea class="form-control" name="describe_if_any" id="describe_if_any" disabled
                                              placeholder="Describe, If any"
                                              cols="">{{ isset($boat_order_received_form->describe_if_any) ? $boat_order_received_form->describe_if_any : '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="boat_shipped_without">*{!! $formContents['boat_shipped_without_label'] ?? "Are there any parts missing that the $product_name was shipped without, that you were unaware of?" !!}</label>
                                    <select class="form-control" name="boat_shipped_without" disabled
                                            id="boat_shipped_without" required>
                                        <option value="">Select</option>
                                        @if(($boat_order_received_form == null))
                                            <option class="Yes">Yes</option>
                                            <option class="No">No</option>
                                        @else
                                            <option
                                                class="Yes" {{ ($boat_order_received_form->boat_shipped_without == 'Yes') ? 'selected="selected"' : '' }}>
                                                Yes
                                            </option>
                                            <option
                                                clas="No" {{ ($boat_order_received_form->boat_shipped_without == 'No') ? 'selected="selected"' : '' }}>
                                                No
                                            </option>
                                        @endif
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="missing_parts">{!! $formContents['missing_parts_label'] ?? "If yes, please provide which parts were missing" !!}</label>
                                    <textarea class="form-control" name="missing_parts" id="missing_parts" disabled
                                              placeholder="If yes, please provide which parts were missing">{{ isset($boat_order_received_form->missing_parts) ? $boat_order_received_form->missing_parts: '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="cosmetic_exterior">*{!! $formContents['cosmetic_exterior_label'] ?? "Please list and describe any Cosmetic Exterior Discrepancies" !!}</label>
                                    <textarea class="form-control" name="cosmetic_exterior" id="cosmetic_exterior"
                                              disabled
                                              placeholder="Please list and describe any Cosmetic Exterior Discrepancies"
                                              required>{{ isset($boat_order_received_form->cosmetic_exterior) ? $boat_order_received_form->cosmetic_exterior: '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="cosmetic_interior">*{!! $formContents['cosmetic_interior_label'] ?? "Please list and describe any Cosmetic Interior Discrepancies" !!}</label>
                                    <textarea class="form-control" name="cosmetic_interior" id="cosmetic_interior"
                                              disabled
                                              placeholder="Please list and describe any Cosmetic Interior Discrepancies"
                                              required>{{ isset($boat_order_received_form->cosmetic_interior) ? $boat_order_received_form->cosmetic_interior: '' }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="component_discrepancies">*{!! $formContents['component_discrepancies_label'] ?? "Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc." !!}</label>
                                    <textarea class="form-control" name="component_discrepancies" required disabled
                                              id="component_discrepancies"
                                              placeholder="Please list and describe any Functional Component Discrepancies (Tower, Windshields, Hatches, Stereo, etc.)">{{ isset($boat_order_received_form->component_discrepancies) ? $boat_order_received_form->component_discrepancies: '' }}</textarea>
                                </div>

                            @endif
                        </div>

                        <div class="tab-pane fade" id="customer" role="tabpanel" aria-labelledby="customer-tab">
                                <?php //dump($boat) ?>
                            @if(isset($customer_information) && !empty($customer_information))
                                <h3>Customer Information</h3>
                                    <?php
                                    //dump($customer_information);
                                    ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        @foreach($customer_information as $information)
                                            <div>
                                                Name: {{ $information->firstname.' '. $information->lastname }}
                                            </div>
                                            <div>
                                                Address1: {{ $information->address1 }}
                                            </div>
                                            <div>
                                                Address2: {{ $information->address2}}
                                            </div>
                                            <div>
                                                City/St/Zip:
                                                {{ $information->city.', '. $information->state.', '.$information->zip}}
                                            </div>
                                            <div>
                                                Phone: {{ $information->cellphone }}
                                            </div>
                                            <div>
                                                Email: {{ $information->email }}
                                            </div>
                                            <div>
                                                Original Owner:
                                                <strong>{{ $information->transfered_to == 'Yes' ? 'Yes' : 'No' }}</strong>
                                            </div>
                                            <div>
                                                {{config('labels.hull_label')}}: {{ $information->hull_id }}
                                            </div>
                                            <div>
                                                Date Owned: {{ $information->date_owned }}
                                            </div>
                                            <hr>
                                        @endforeach
                                    </div>
                                </div>
                            @else

                            @endif

                        </div>


                        <div class="tab-pane fade" id="marketplacemedia" role="tabpanel"
                             aria-labelledby="marketplacemedia-tab">

                            <link
                                href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                                rel="stylesheet">

                            <script
                                src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>


                            <div class="row">
                                <div class='col-sm-2'>
                                    <div class="form-group">
                                        <label for="dc_id"><strong>Marketplace Price</strong></label>

                                    </div>
                                </div>
                                <div class='col-sm-2'>
                                    <div class="form-group">
                                        <input type="text" id="marketplaceprice" name="marketplaceprice"
                                               placeholder="Marketplace Price" value="{{$market_price}}"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class='col-sm-3'>
                                    <div class="form-group">
                                        <button name="upd" value="close" type="button"
                                                class="btn update-form-for-admin green-btn"
                                                id="update-marketprice">Update
                                        </button>
                                    </div>
                                </div>
                                <div class='col-sm-2'>
                                    <div class="form-group">


                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class='col-sm-2'>
                                    <div class="form-group">
                                        <label for="dc_id"><strong>Marketplace Notes</strong></label>

                                    </div>
                                </div>
                                <div class='col-sm-2'>
                                    <div class="form-group">
                                         <textarea type="text" id="marketplacenotes" name="marketplacenotes"
                                                   placeholder="Marketplace Notes"
                                                   class="form-control">{{@$data->market_notes}}</textarea>
                                    </div>
                                </div>
                                <div class='col-sm-3'>
                                    <div class="form-group">
                                        <button name="updnotes" value="close" type="button"
                                                class="btn update-form-for-admin green-btn"
                                                id="update-marketnotes">Update
                                        </button>
                                    </div>
                                </div>
                                <div class='col-sm-2'>
                                    <div class="form-group">


                                    </div>
                                </div>
                            </div>
                            <br/>
                            <form action="{{ route('marketplace.storeMediaFiles') }}" method="post"
                                  enctype="multipart/form-data" id="dropzone" class="dropzone">
                                @csrf
                                <div>
                                    <h3>Upload Multiple Images and Videos By Click On Box</h3>
                                </div>
                                <input type="hidden" id="order_id" name="order_id"
                                       value="{{$data->order_id}}">

                            </form>
                            <br />
                            <div>

                                <!-- Buttons to choose list or grid view -->
                                <a class="btnwar btnwar2 active" onclick="listView()">
                                    <i class="fa fa-bars"></i> List
                                </a>
                                <a class="btnwar btnwar3" onclick="gridView()"><i
                                        class="fa fa-th-large"></i> Grid
                                </a>
                            </div>
                            <br />
                            <div id="attachment-list">

                                <table class="table table-on-create" id="attachment-table">
                                    <thead class="thead-dark table-bordered">
                                    <tr class="">
                                        <th><input type="checkbox" id="check_all"
                                                   class="checkAll" {{ count($attachments) < 1 ? "disabled" : "" }}></th>
                                        <th></th>
                                        <th>ID</th>
                                        <th>Created By</th>
                                        <th>Date</th>
                                        <th>Name</th>
                                        <th>Description</th>

                                    </tr>
                                    </thead>

                                        <?php $count = 1; ?>
                                    @foreach($attachments as  $value => $option)

                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td><input type="checkbox" class="checkbox" data-id="{{ $option->id }}"></td>

                                            <td><a title="Edit" href="javascript:;"
                                                   id="edit_attachmentlist" data-id="{{$option->id}}"><i class="fas fa-edit"></i></a><a title="Delete" href="javascript:;"
                                                                                                                                        onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ @$count }})"
                                                                                                                                        id="attachment-delete">
                                                    <i class="fas fa-trash"></i>
                                                </a>

                                                    <?php if ($option->default == '0') { ?>
                                                <a data-item-id="{{ $option->id }}" href="#"
                                                   name="default" id="default">Make default</a>
                                                <?php } ?>
                                                    <?php if ($option->default == '1') { ?>
                                                default
                                                <?php } ?>

                                            </td>
                                            <td class="c">{{ $count }}</td>
                                            <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                            <td class="created_by">{{$option->name}}</td>
                                            @php
                                                $userTz = auth()->user()->timezone ?? config('app.timezone');
                                            @endphp

                                            <td class="created_from">
                                                {{ \Carbon\Carbon::parse($option->created_at)->timezone($userTz)->format('Y-m-d H:i:s') }}
                                            </td>
                                            <td class="image_name"><a id="show-attachment-marketplace"
                                                                      data-item-id="{{ $option->id }}"
                                                                      title="{{ $option->filename }}"
                                                >{{$option->filename}}</a>
                                            </td>
                                            <td class="imagedesc_{{$option->id}}">{{@$option->description }}</td>

                                                <?php $count++; ?>
                                        </tr>
                                    @endforeach
                                </table>
                                <div class="col text-center">
                                    <a href="{{ url('product-orders/'.$boat->order_id.'/download-all') }}" target="_blank"
                                       class="btn black-btn"
                                       id="download_all" >Download All
                                    </a>

                                    <form method="post" action="">
                                        <input type="hidden" name="_method" value="_DELETE">
                                        @csrf
                                        <button type="button" class="btn red-btn" id="delete_all_image">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div id="attachment-grid">


                            </div>

                            <div class="modal fade" id="editmarketplace_desc" tabindex="-1" role="dialog"
                                 aria-labelledby="editmarketplace_desc-label"
                                 aria-hidden="true">
                                <div class="modal-dialog modal-sm" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="add_notes-label">Edit Description</h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close"><span
                                                    aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body" id="editmarketplace_desc-body-content">
                                            <div class="card text-white bg-dark mb-0">
                                                <!-- desc -->
                                                <div class="form-group">
                                                    <label class="col-form-label"
                                                           for="modal-input-id">Description:</label>
                                                    <textarea class="form-control rounded-0"
                                                              name="editmarketplace_description"
                                                              id="editmarketplace_description" rows="10"></textarea>
                                                </div><!-- /desc -->
                                                <input type="hidden" id="editmarketplacedescmodal" name="editmarketplacedescmodal">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn green-btn" id="description-submit"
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
                            <script type="text/javascript">
                                /*  Dropzone.options.imageUpload = {
                                      maxFilesize         :       1,
                                      acceptedFiles: ".jpeg,.jpg,.png,.gif"
                                  };*/
                                Dropzone.options.dropzone =
                                    {
                                        maxFiles: {{@$file_no}},
                                        maxFilesize: {{@$file_limit}},
                                        //~ renameFile: function(file) {
                                        //~ var dt = new Date();
                                        //~ var time = dt.getTime();
                                        //~ return time+"-"+file.name;    // to rename file name but i didn't use it. i renamed file with php in controller.
                                        //~ },
                                        acceptedFiles: "{{@$extns}}",
                                        addRemoveLinks: true,
                                        timeout: 50000,
                                        init: function () {

                                            this.on('completemultiple', function () {
                                                location.reload(true);
                                            });
                                        },
                                        removedfile: function (file) {
                                            /*                  if (this.options.dictRemoveFile) {
                                                                  return Dropzone.confirm("Are You Sure to " + this.options.dictRemoveFile, function () {
                                                                      if (file.previewElement.id != "") {
                                                                          var name = file.previewElement.id;
                                                                      } else {
                                                                          var name = file.name;
                                                                      }
                                                                      //console.log(name);
                                                                      $.ajax({
                                                                          headers: {
                                                                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                                                          },
                                                                          type: 'POST',
                                                                          url: '/marketplace/DeleteMediaAttachments/',
                                                                          data: {filename: name},
                                                                          success: function (data) {
                                                                              alert(data.success + " File has been successfully removed!");
                                                                          },
                                                                          error: function (e) {
                                                                              //  console.log(e);
                                                                          }
                                                                      });
                                                                      var fileRef;
                                                                      return (fileRef = file.previewElement) != null ?
                                                                          fileRef.parentNode.removeChild(file.previewElement) : void 0;
                                                                  });
                                                              }*/
                                        },

                                        success: function (file, response) {

                                            //
                                            // $( '#delete_all_image' ).prop( "disabled", false );
                                            $(".checkAll").attr("disabled", false);

                                            let table_counter = 0;
                                            let last_counter = $('#attachment-table tr').last().attr('id');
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

                                            dteSplit = response.lastinsert.created_at.split("-");
                                            yr = dteSplit[0]; //special yr format, take last 2 digits
                                            month = dteSplit[1];
                                            day = dteSplit[2];

                                            finalDate = month + "/" + day + "/" + yr;

                                            let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                                '<td><input type="checkbox" class="checkbox" data-id="' + response.lastinsert.id + '"></td>' +
                                                '<td>&nbsp;' +
                                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash"></i></a> <a data-item-id="' + response.lastinsert.id + '"  title="Mark as Default" href="javascript:;"  id="default" >Make default</a> </td>' +
                                                '<td class="c">' + table_counter + '</td>' +
                                                '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                                '<td class="created_by">' + response.lastinsert.name + '</td>' +
                                                '<td class="created_from">' + finalDate + '</td>' +
                                                '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-marketplace" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '" >' + response.lastinsert.filename + '</a></td>' +
                                                '<td class="imagedesc_'+response.lastinsert.id+'">' + response.lastinsert.description + '</td>' +
                                                '</tr>';


                                            let partscount = $('#attachmentcount').text().replace('(', '');

                                            partscount = partscount.replace(')', '');


                                            if (partscount == "") {

                                                partscount = 0;
                                            }

                                            let partsc = parseInt(partscount) + parseInt(1);

                                            $('#attachmentcount').text('(' + partsc + ')');

                                            $('#attachment-table').append(html);
                                            //   console.log(response);
                                            file.previewElement.id = response.success;

                                            $('.dz-preview').remove()

                                            //console.log(file);
                                            // set new images names in dropzone’s preview box.
                                            var olddatadzname = file.previewElement.querySelector("[data-dz-name]");
                                            file.previewElement.querySelector("img").alt = response.success;
                                            olddatadzname.innerHTML = response.success;
                                        },
                                        error: function (file, response) {
                                            if ($.type(response) === "string")
                                                var message = response; //dropzone sends it's own error messages in string
                                            else
                                                var message = response.message;
                                            file.previewElement.classList.add("dz-error");
                                            _ref = file.previewElement.querySelectorAll("[data-dz-errormessage]");
                                            _results = [];
                                            for (_i = 0, _len = _ref.length; _i < _len; _i++) {
                                                node = _ref[_i];
                                                _results.push(node.textContent = message);
                                            }
                                            return _results;
                                        }

                                    };
                            </script>

                        </div>



                        <div class="tab-pane fade {{ !empty(old('tab')) && old('tab') == 'generalnotes-tab' ? 'show active' : '' }}"
                             id="generalnotes" role="tabpanel" aria-labelledby="generalnotes-tab">
                            <div id="generalnotes_details" class="col-md-12">
                                <div class="table-responsive">
                                    <div class="">
                                        <span><strong>General Notes</strong></span>
                                        <button  class="btn green-btn btn-main" href="#"
                                                 id="add_general_notes">Add
                                            Note
                                        </button>
                                    </div>
                                    <br>
                                    <table class="table table-on-create" id="generalnotes-table">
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
                                                @php
                                                    $userTz = auth()->user()->timezone ?? config('app.timezone');
                                                @endphp

                                                <td class="created_from">
                                                    {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}
                                                </td>
                                                <td class="created_by">{{$option->name}}</td>
                                                <td class="notes_desc preserveLines">{{$option->notes}}</td>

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
                                                    <textarea class="form-control rounded-0 preserveLines"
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

                        <div class="tab-pane fade {{ !empty(old('tab')) && old('tab') == 'service-tab' ? 'show active' : '' }}"
                             id="service" role="tabpanel" aria-labelledby="service-tab">

                            <div class="row">


                                <div class="col-sm-12">

                                    <table class="table table-on-create" id="service-table">
                                        <thead class="thead-dark table-bordered">
                                        <tr class="">
                                            <th></th>
                                            {{--<th>DC ID</th>--}}
                                            <th>Name</th>
                                            {{--  <th>Svc Comm #</th>--}}
                                            <th>Level</th>
                                            <th>Coverage Type</th>
                                            <th>Must Be Corrected</th>
                                        </tr>
                                        </thead>
                                            <?php $count = 1; ?>
                                        @foreach($servicecoms as $value => $option)
                                            {{--  {{ dump($data[$value]) }}--}}
                                            <tr class="data-row" id="tr_{{$count}}">
                                                    <?php //dd($data); ?>
                                                <td><a href="/servicecommunications/{{$option->id}}">{{$count}}</a></td>
                                                {{--<td class="c">{{ $option->dc_id }}</td>--}}
                                                <td>{{$option->name}}</td>
                                                {{-- <td>{{$option->communication}}</td>--}}
                                                <td>{{$option->level}}</td>
                                                <td>{{$option->coverage_type}}</td>
                                                <td>{{$option->must_be_corrected}}</td>

                                                    <?php $count++; ?>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>

                            </div>
                        </div>

                        <div class="tab-pane fade {{ !empty(old('tab')) && old('tab') == 'agreement-tab' ? 'show active' : '' }}" id="agreement" role="tabpanel" aria-labelledby="agreement-tab">

                            <table id="productagreementsTable" class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>Actions</th>
                                    <th>ID</th>
                                    <th>Agreement</th>
                                    <th>Boat Order / Hull</th>
                                    <th>Branding</th>
                                    <th>User Type</th>
                                    <th>User</th>
                                    <th>Assigned By</th>
                                    <th>Assigned At</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($assignments as $assignment)
                                    <tr>
                                        <td>
                                            <a href="{{ route('boat_order_agreement.download', $assignment->id) }}" class="text-danger ml-2" target="_blank">
                                                <i class="fa fa-file-pdf"></i>
                                            </a>
                                        </td>
                                        <td>{{ $assignment->id }}</td>
                                        <td>{{ $assignment->agreement_title ?? 'N/A' }}</td>
                                        <td>{{ $assignment->order_id }} - Hull: {{ $assignment->hull_id }}</td>
                                        <td>{{ $assignment->branding_name ?? 'N/A' }}</td>
                                        <td>{{ ucfirst($assignment->user_type) }}</td>
                                        <td>{{ $assignment->user_name ?? 'N/A' }}</td>
                                        <td>{{ $assignment->assigned_by_name ?? 'System' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($assignment->assigned_at)->format('d M Y H:i') }}</td>


                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="jsScroll" class="scroll" onclick="scrollToTop();">
                        <i class="fa fa-angle-up"></i>
                    </div>

                    <div class="modal fade" id="imageGalleryModal" tabindex="-1">
                        <div class="modal-dialog modal-xl modal-dialog-centered">
                            <div class="modal-content">

                                <div class="modal-body text-center position-relative">

                                    <!-- PREV -->
                                    <button id="prevImage"
                                            class="btn btn-dark"
                                            style="position:absolute;left:10px;top:50%;transform:translateY(-50%);z-index:10;">
                                        ‹
                                    </button>

                                    <!-- IMAGE -->
                                    <div style="overflow:hidden">
                                        <img id="galleryImage"
                                             src=""
                                             style="max-width:100%;max-height:80vh;cursor:zoom-in;transition:transform .3s;">
                                    </div>

                                    <!-- NEXT -->
                                    <button id="nextImage"
                                            class="btn btn-dark"
                                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);z-index:10;">
                                        ›
                                    </button>

                                    <!-- COUNTER -->
                                    <div id="galleryCounter"
                                         style="position:absolute;bottom:10px;left:50%;transform:translateX(-50%);
                     background:rgba(0,0,0,0.6);color:#fff;padding:5px 12px;border-radius:20px;">
                                    </div>

                                </div>

                            </div>
                        </div>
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
                                        <span id="new_error"></span>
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
                                        data-dismiss="modal">Submit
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
                                        <span id="new_error"></span>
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
                                            <input type="number" name="modal-input-dealer_price"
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
                                <button  type="submit" class="btn green-btn"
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

                    let galleryImages = [];
                    let currentIndex = 0;
                    let zoomed = false;

                    /* CLICK IMAGE */
                    $(document).on('click', '.gallery-image', function () {

                        galleryImages = [];

                        // 🔥 get ONLY active tab container
                        let container = $(this).closest('.tab-pane');

                        // collect images ONLY from that tab
                        container.find('.gallery-image').each(function () {

                            let src = $(this).data('src');

                            if (galleryImages.indexOf(src) === -1) {
                                galleryImages.push(src);
                            }

                        });

                        // correct index
                        let clickedSrc = $(this).data('src');
                        currentIndex = galleryImages.indexOf(clickedSrc);

                        showImage();

                        $('#imageGalleryModal').modal('show');
                    });

                    /* SHOW IMAGE */
                    function showImage() {
                        $('#galleryImage').attr('src', galleryImages[currentIndex]);
                        $('#galleryCounter').text(
                            (currentIndex + 1) + " / " + galleryImages.length
                        );
                    }

                    /* NEXT */
                    $('#nextImage').click(function () {
                        currentIndex = (currentIndex + 1) % galleryImages.length;
                        resetZoom();
                        showImage();
                    });

                    /* PREVIOUS */
                    $('#prevImage').click(function () {
                        currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
                        resetZoom();
                        showImage();
                    });

                    /* ZOOM */
                    $('#galleryImage').click(function () {
                        zoomed = !zoomed;
                        $(this).css('transform', zoomed ? 'scale(2)' : 'scale(1)');
                    });

                    /* RESET */
                    function resetZoom() {
                        zoomed = false;
                        $('#galleryImage').css('transform', 'scale(1)');
                    }

                    /* KEYBOARD */
                    $(document).keydown(function (e) {
                        if (!$('#imageGalleryModal').hasClass('show')) return;

                        if (e.key === "ArrowRight") $('#nextImage').click();
                        if (e.key === "ArrowLeft") $('#prevImage').click();
                    });

                    // List View
                    function listView() {
                        $('#attachment-list').css('display', 'block');
                        $('#attachment-grid').css('display', 'none');
                        $('.btnwar3').removeClass('active');
                        $('.btnwar2').addClass('active');
                    }

                    // Grid View
                    function gridView() {
                        $('#attachment-list').css('display', 'none');
                        $('#attachment-grid').css('display', 'block');
                        $('.btnwar3').addClass('active');
                        $('.btnwar2').removeClass('active');
                        $.ajax({
                            url: '/boat/grid-attachments',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'order_id': {{$boat->order_id}},
                                'type': 'boat',
                                'mfg_status':'{{$boat->mfg_status}}',
                                'from':'dealer',

                            },
                            success: function (result) {

                                $('#attachment-grid').html(result);
                            }
                        });
                    }
                    // List View
                    function listImageView() {
                        $('#attachmentimage-list').css('display', 'block');
                        $('#attachmentimage-grid').css('display', 'none');
                        $('.btnwarimage3').removeClass('active');
                        $('.btnwarimage2').addClass('active');
                    }

                    // Grid View
                    function gridImageView() {
                        $('#attachmentimage-list').css('display', 'none');
                        $('#attachmentimage-grid').css('display', 'block');
                        $('.btnwarimage3').addClass('active');
                        $('.btnwarimage2').removeClass('active');
                        $.ajax({
                            url: '/boat/grid-attachmentsimagesdealer',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'order_id': {{$boat->order_id}},
                                'type': 'image',

                            },
                            success: function (result) {

                                $('#attachmentimage-grid').html(result);
                            }
                        });
                    }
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

                    $(document).on('change', "#dealer_cost", function () {
                        var isChecked = $("#dealer_cost").is(":checked");
                        if (isChecked) {

                            var allElements = document.querySelectorAll('[id="dealer_column"]');
                            new_display_value = "block";
                            for (i = 0; i < allElements.length; i++) {
                                allElements[i].style.display = new_display_value;
                            }
                            // $("#dealer_column").css({"display": "block"});
                        } else {

                            var allElements = document.querySelectorAll('[id="dealer_column"]');
                            new_display_value = "none";
                            for (i = 0; i < allElements.length; i++) {
                                allElements[i].style.display = new_display_value;
                            }
                            //$("#dealer_column").css({"display": "none"});
                        }

                    })
                    $(document).on('change', "#marketplace", function () {


                        var marketprice = {{$market_price}};
                        var attacount = {{ count($attachments) }};

                        console.log(marketprice);
                        if (marketprice > 0 && attacount > 0) {


                        } else {

                            alert("please add Marketprice and atleast one media in marketplace")

                            $(".toggle").toggleClass('btn-success off');
                            $(".toggle").removeClass('btn-danger');
                            location.reload();

                            return false;
                        }

                        var isChecked = $("#marketplace").is(":checked");
                        if (isChecked) {
                            // alert("CheckBox checked.");
                            $.ajax({
                                url: "{{url('marketplace/AddtoMarket')}}",
                                type: "POST",
                                data: {
                                    order_id: {{$boat->order_id}},
                                    user_id: {{$boat->user_id}},
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {

                                    location.reload();
                                }
                            });
                        } else {
                            //alert("CheckBox not checked.");

                            $.ajax({
                                url: "{{url('marketplace/RemoveFromMarket')}}",
                                type: "POST",
                                data: {
                                    order_id: {{$boat->order_id}},
                                    user_id: {{$boat->user_id}},
                                    market_price:$("#marketplaceprice").val(),
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {

                                }
                            });
                        }

                    });

                </script>
            @endpush
            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
            <script>


                function deleteGeneralNotesRow(_this, count) {

                    var conf = confirm("Are you sure you want to Delete Notes ID: " + count + '?');

                    if (conf == true) {


                        var row = $(_this).closest(".data-row");


                        var note_id = row.children(".result_id").text();




                        $(_this).closest('tr').remove();


                        $.ajax({
                            url: '/generalnotes/delete-notes',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'note_id': note_id,
                                'order_id' : {{$boat->order_id}},
                                'type': 'boat',
                            },
                            success: function (result) {

                                alert('Note Deleted');


                            }
                        });

                    }
                }
                function deleteAttachmentRow(_this, options, count) {

                    var conf = confirm("Are you sure you want to Delete Media ID: " + count + '?');

                    if (conf == true) {


                        var row = $(_this).closest(".data-row");


                        var attachment_id = row.children(".result_id").text();

                        var order_id = {{$boat->order_id}};


                        $(_this).closest('tr').remove();


                        $.ajax({
                            url: '/marketplace/delete-attachment',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'attachment_id': options,
                                'order_id': order_id,
                            },
                            success: function (result) {

                                window.location.reload();
                                // location.reload(true);
                            }
                        });

                    }
                }

                function copyText() {
                    var copyText = document.getElementById("bolnumber");
                    copyText.select();
                    copyText.setSelectionRange(0, 99999);
                    navigator.clipboard.writeText(copyText.value);
                }

                $(document).ready(function () {

                    $('#images-tab').on('click', function () {

                        gridImageView();

                    });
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

                                    window.open('/product-orders/{{$boat->order_id}}/invoicepdf?show=1&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                                } else if (data == "BSB" && currency.length == 2) {

                                    window.open('/product-orders/{{$boat->order_id}}/invoicepdf?show=2&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                } else if (data == "SWIFT" && (currency[0] == "USD")) {

                                    window.open('/product-orders/{{$boat->order_id}}/invoicepdf?show=3&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                } else if (data == "BSB" && (currency[0] == "AUD")) {

                                    window.open('/product-orders/{{$boat->order_id}}/invoicepdf?show=4&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                                } else if (data == "SWIFT" && (currency[0] == "AUD")) {

                                    window.open('/product-orders/{{$boat->order_id}}/invoicepdf?show=5&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                } else if (data == "BSB" && (currency[0] == "USD")) {

                                    window.open('/product-orders/{{$boat->order_id}}/invoicepdf?show=6&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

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

                    $(document).on('click', "#edit_attachmentlist", function () {

                        var options = {
                            'backdrop': 'static'
                        };
                        var attachment_id = $(this).data("id");
                        $('#editmarketplacedescmodal').val(attachment_id);
                        $('#editmarketplace_description').val($('.imagedesc_'+attachment_id).text());


                        $('#editmarketplace_desc').modal(options);

                    });

                    $('#marketplacemedia-tab').on('click', function () {

                        gridView();

                    });

                    $('#description-submit').on('click', function () {

                        var attachment_desc = $("#editmarketplace_description").val();
                        var attachment_id = $("#editmarketplacedescmodal").val();

                        if (attachment_desc == "") {
                            alert('Please enter description');
                            return false;
                        }

                        $.ajax({
                            url: '/boat/edit-part-description',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'order_id': {{$boat->order_id}},
                                'attachment_desc': attachment_desc,
                                'attachment_id':attachment_id,

                            },
                            success: function (result) {

                                alert('Description Updated');
                                $('#imagedesc_'+attachment_id).text(result);
                                $('.imagedesc_'+attachment_id).text(result);




                            }
                        });

                    });

                    $('#delete_all_image').on('click', function () {

                        var idsArr = [];
                        $(".checkbox:checked").each(function () {
                            idsArr.push($(this).attr('data-id'));
                        });

                        if (idsArr.length <= 0) {
                            alert("Please select at least one image or video to delete.");
                        } else {
                            if (confirm("Are you sure you want to delete all the files?")) {
                                $.ajax({
                                    url: "{{ url('/product/product-orders/marketplace/delete-all') }}",
                                    type: "POST",
                                    data: {
                                        order_id: {{ $boat->order_id }},
                                        marketplace_id: idsArr,
                                        _token: '{{ csrf_token() }}',
                                    },
                                    dataType: 'json',
                                    success: function (data) {
                                        // if (data['status']==true) {
                                        //     $(".checkbox:checked").each(function() {
                                        //         $(this).parents("tr").remove();
                                        //     });
                                        //     alert(data['message']);
                                        // } else {
                                        //     alert('Whoops Something went wrong!!');
                                        // }
                                        alert(data['message']);
                                        location.reload();
                                    },
                                    error: function (data) {
                                        //alert(data.responseText);
                                    }
                                });
                            }
                        }
                    });

                    $('#update-marketprice').on('click', function () {


                        var market_price = $('#marketplaceprice').val();

                        $.ajax({
                            url: "{{url('marketplace/AddtoMarketprice')}}",
                            type: "POST",
                            data: {
                                order_id: {{$boat->order_id}},
                                market_price: market_price,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            beforeSend: function () {
                                $("#overlay").fadeIn();
                            },
                            complete: function () {
                                location.reload();
                                $("#overlay").fadeOut();
                            },
                            success: function (res) {

                                location.reload();
                            }
                        });

                    });

                    $('#update-marketnotes').on('click', function () {


                        var market_notes = $('#marketplacenotes').val();

                        $.ajax({
                            url: "{{url('marketplace/MarketplaceNotes')}}",
                            type: "POST",
                            data: {
                                order_id: {{$order->order_id}},
                                market_notes: market_notes,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            beforeSend: function () {
                                $("#overlay").fadeIn();
                            },
                            complete: function () {
                                location.reload();
                                $("#overlay").fadeOut();
                            },
                            success: function (res) {

                                location.reload();

                            }
                        });

                    });

                    // on modal hide
                    $('#add-new-cutom').on('hide.bs.modal', function () {
                        $("#add-new-cutom").trigger("reset");
                    })

                    // on modal show
                    $('#add-new-cutom').on('show.bs.modal', function () {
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
                                url: "{{route('product-order.addcustom')}}",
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
                        var retail_price = row.children(".dealer").text();
                        let finalPrice = retail_price.replace('$', '');
                        var part_number = row.children(".part").text();
                        $('#modal-input-desc').val(part_desc);
                        $('#modal-input-dealer_price').val(finalPrice);
                        $("#modal-input-part-number").val(part_number);
                        $("#modal-input-spec-id").val(model_spec_id);
                        $('#edit-miscellaneous-submit').on('click', function (e) {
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
                                url: "{{url('/product/product-orders/update-miscellaneous-items')}}",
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
                                        '<td class="align-middle">' +
                                        '<a id="edit-miscellaneous-item" data-item-id="' + model_option_spec_id + '"  title="Edit">' +
                                        '<i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;' +
                                        '<a id="delete-custom-item" data-item-id="' + model_option_spec_id + '"  title="Delete" >' +
                                        '<i class="fas fa-trash"></i></a>' +
                                        '</td>' +
                                        '<td class="align-middle description">' + res.description + '</td>' +
                                        '<td width="5%"><strong></strong></td>' +
                                        '<td class="align-middle dealer text-right">$' + price.toFixed(2) + '</td>' +
                                        '<td class="align-middle part">' + res.part_number + '</td>' +
                                        '');
                                    $('#modal-input-desc').val(part_desc);
                                    //e.preventDefault();
                                }
                            });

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
                                url: "{{route('product-order.deletecustom')}}",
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
                                url: "{{url('product/StoreChildProduct')}}",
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


                    $('a[data-toggle="tab"]').on("shown.bs.tab", function (e) {
                        var id = $(e.target).attr("href");
                        //  var id = "#marketplacemedia";
                        localStorage.setItem('selectedTabBoat', id)
                    });

                    var selectedTab = localStorage.getItem('selectedTabBoat');
                    if (selectedTab != null) {

                        if(selectedTab == "#marketplacemedia")
                        {
                            gridView();
                        }
                        $('a[data-toggle="tab"][href="' + selectedTab + '"]').tab('show');
                    }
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
                        url: "{{url('product/GetChildProduct')}}",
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
                            'type':'boat',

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
                                '<td id="notes_desc" class="notes_desc preserveLines" data-value="' + result + '">' + result.notes + '</td>' +
                                '</tr>';

                            $("#generalnote-description").val('');
                            $('#generalnotes-table').append(html);



                        }
                    });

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
                            @if(($data->mfg_status == 'Drafted' || $data->mfg_status == 'Ordered' || $data->mfg_status == 'Ordered (A)'))
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary" id="add-submit" data-dismiss="modal">
                                        Submit
                                    </button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            @endif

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
