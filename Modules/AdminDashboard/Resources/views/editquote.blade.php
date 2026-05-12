@extends('layouts.app')
@section('title', 'Admin Edit '.$product_name.' Order')
@section('content')

    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css">
    <script src="//code.jquery.com/jquery-1.12.4.js"></script>
    <script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

    <div class="container admin-edit-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            @if (\Session::has('danger'))
                <div class="alert alert-danger">
                    <p>{{ \Session::get('danger') }}</p>
                </div>
            @endif
            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <strong>Opps!</strong> Something went wrong, please check below errors.<br><br>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="card">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ (old('tab') ?? session('tab')) == 'home-tab' ? 'active' : '' }}"
                           id="home-tab" data-toggle="tab" href="#home" role="tab"
                           aria-controls="home" aria-selected="true">Edit Order : QO{{$orders[0]->order_id}}
                            : {{$orders[0]->name}} : {{$orders[0]->mfg}} {{$orders[0]->year}} {{$orders[0]->model}}
                            {{ $orders[0]->dc_id == null ? '' : ' : '.$orders[0]->dc_id }}
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ (old('tab') ?? session('tab')) == 'generalnotes-tab' ? 'active' : '' }}" id="generalnotes-tab" data-toggle="tab" href="#generalnotes" role="tab"
                           aria-controls="generalnotes" aria-selected="false">General Notes</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                           {{ (old('tab') ?? session('tab')) == 'history-tab' ? 'active' : '' }} id="history-tab"
                           data-toggle="tab" data-tab-group="tab" href="#history" role="tab"
                           aria-controls="history" aria-selected="false">History</a>
                    </li>

                    <li class="nav-item back float-right1">
                        <a id="pdfdownload" title="PDF" href="{{ url("/product-orders/".$orders[0]->order_id."/pdfquote") }}" class="btn btn-primary ">Download PDF</a>
                        <a id="convert_to_invoice" class="btn btn-primary green-btn"  title="Convert to Order">Convert to Order</a>
                        <a onclick="history.go(-1); return false;" class="btn btn-primary  black-btn btn-main">Back</a>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link {{ (old('tab') ?? session('tab')) == 'adminnotes-tab' ? 'active' : '' }}" id="adminnotes-tab" data-toggle="tab" href="#adminnotes" role="tab"
                           aria-controls="adminnotes" aria-selected="false">Admin Notes <?php echo "<span id='adminnotescount'>(" . count(@$adminnotes) . ")</span>";  ?></a>
                    </li>

                </ul>
            </div>

            <div class="card-body bordertab">
                <input type="hidden" name="tab" id="active-tab-input" value="{{ old('tab', session('tab')) }}">
                <div class="tab-content" id="myTabContent">
                    <button class="scroll1" onclick="tobottom()"><i class="fa fa-angle-down"></i></button>
                    <div class="tab-pane {{ (old('tab') ?? session('tab')) == 'home-tab' ? 'show active' : '' }}"
                         id="home" role="tabpanel" aria-labelledby="home-tab">

                        @foreach($orders as $order)


                            {!! Form::model($order, ['route' => ['admin-dashboard.updatequote', $order->order_id], 'method'=>'POST','id'=>'editorder'],array('class' => 'form-inline')) !!}

                            <div class="row">
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="mfg"><strong>Brand</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('mfg', null, array('placeholder' => 'Brand','class' => 'form-control', 'id' => 'mfg' ,'readonly')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#mfg">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="year"><strong>Year</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('year', null, array('placeholder' => 'Year','class' => 'form-control', 'id' => 'year' ,'readonly')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#year">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="model"><strong>Model</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('model', null, array('placeholder' => 'Model','class' => 'form-control', 'id' => 'model' ,'readonly')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#model">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="color"><strong>Color</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('color', null, array('placeholder' => 'Color','class' => 'form-control', 'id' => 'color' ,'readonly')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#color">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="engine"><strong>Engine</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('engine', null, array('placeholder' => 'Engine','class' => 'form-control', 'id' => 'engine' ,'readonly')) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#engine">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="unique_id"><strong>Unique ID</strong></label>
                                        <div class="input-group">
                                            {!! Form::text('unique_id', null, array('placeholder' => 'Unique ID','class' => 'form-control', 'id' => 'unique_id' )) !!}
                                            <div class="input-group-append">
                                                <button type="button" class="copy-text btn btn-outline-secondary"
                                                        data-clipboard-target="#unique_id">
                                                    Copy
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="row">
                                <div class='col-sm-4'>
                                    <div class="form-group">
                                        <label for="date_delivered"><strong>PO#</strong></label>
                                        <input type="text" id="po" name="po" placeholder="PO" value="{{ $order->po }}"
                                               class="form-control">
                                    </div>
                                </div>
                                <div class="col-md-4">

                                    <div class="">
                                        <b>DC</b> <input type="checkbox" class="" value=""
                                                         name="dealer_cost" id="dealer_cost">

                                        <b>Only DC</b> <input  type="checkbox" class="" value="" name="onlydealer_cost" id="onlydealer_cost">

                                    </div>
                                </div>
                            </div>



                            <table class="table table-bordered table-hove table-form">
                                <thead>

                                </thead>
                                <tbody>
                                <tr>
                                    <td width="5%" align="center"></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>

                                    <td class="" style="display: none" id="dealer_column"><strong>Dealer
                                            Price</strong></td>

                                    <td class="" id="oldretail_column"><strong>Retail Price</strong></td>


                                </tr>

                                <tr>
                                    <td width="5%" align="center"></td>
                                    <td width="68.6%" class="order-text"><abbr>{{$product_name}} Base </abbr><b></b></td>

                                    <td width="14%"></td>
                                    <td width="4.8%"></td>
                                    <td width="12%" class="text-right" id="dealer_column"
                                        style="display: none;">
                                        ${{number_format((float)$basedealerprice,2,'.',',')}}</td>
                                    <td width="12%" class="text-right" id="oldretail_column"
                                    >${{number_format((float)$baseretailprice,2,'.',',')}}</td>

                                </tr>
                                <tr>
                                    <td></td>
                                    <td  class="order-text"><abbr>{{$product_name}} Manufacturer Options </abbr><b></b></td>

                                    <td></td>
                                    <td></td>
                                    <td  class="text-right" id="dealer_column"
                                         style="display: none;">
                                        ${{number_format((float)$mandealerprice,2,'.',',')}}</td>
                                    <td class="text-right" id="oldretail_column"
                                    >${{number_format((float)$manretailprice,2,'.',',')}}</td>

                                </tr>
                                <tr>
                                    <td></td>
                                    <td  class="order-text"><abbr>Misc Options </abbr><b></b></td>

                                    <td></td>
                                    <td></td>
                                    <td  class="text-right" id="dealer_column"
                                         style="display: none;">
                                    </td>
                                    <td class="text-right" id="oldretail_column"
                                    >${{number_format((float)$boatitemstotal,2,'.',',')}}</td>

                                </tr>

                                <tr>
                                    <td></td>
                                    <td  class="order-text"><abbr>Total </abbr><b></b></td>

                                    <td></td>
                                    <td></td>
                                    <td  class="text-right" id="dealer_column"
                                         style="display: none;">
                                        ${{number_format((float)($basedealerprice+$mandealerprice),2,'.',',')}}
                                    </td>
                                    <td class="text-right" id="oldretail_column"
                                    >${{number_format((float)($baseretailprice+$manretailprice+$boatitemstotal),2,'.',',')}}</td>

                                </tr>
                                </tbody>

                            </table>






                            <table class="table table-bordered table-hove table-form" id="order">
                                @foreach($formoptions as $formoption)
                                    @php
                                        $show_model_clip_images = '';
                                           if($formoption['imagescount'] > 0)
                                           {
                                           $show_model_clip_images = '<span><a id="show-image-model-slider" data-item-id="'.$formoption['id'].'"><i class="fas fa-paperclip"></i></a></span>';
                                           }
                                    @endphp
                                    <thead class="thead-dark">
                                    <tr>
                                        <th colspan="10">{{ $formoption['name'] }} <?php echo htmlspecialchars_decode($show_model_clip_images) ?></th>
                                    </tr>
                                    </thead>


                                    <tr>
                                        <td width="5%" align="center"></td>
                                        <td><strong>Description</strong></td>
                                        <td><strong>Part Number</strong></td>
                                        <td><strong>Take%</strong></td>

                                        <td  class="" style="display: none" id="dealer_column"><strong>Dealer
                                                Price</strong></td>
                                        <td class="" id="oldretail_column"><strong>Retail Price</strong></td>


                                    </tr><?php $specss = $formoption[ 'specs' ]; ?>

                                    @foreach($specss as $specs)

                                            <?php $mustselect1 = "Must Select 1";
                                            $mustselect1or0 = "Select 0 or 1";
                                            $mustselect0ormore = "Select 0 or more";
                                            $atleast1 = "Select at least 1";
                                            $selectAll = "Select All";
                                            $childtrailers = "Manufacturer Options for Trailer (Must Select 1)";
                                            $child_product = "";
                                            $viewchild = "";
                                            $model_option_id = $specs->id;
                                            $show_clip_images = '';
                                            if ($specs->imagescount > 0) {
                                                $show_clip_images = '<span><a id="show-image-slider" data-item-id="' . $specs->id . '"><i class="fas fa-paperclip"></i></a></span>';
                                            }
                                        if (strpos($formoption[ 'name' ], $atleast1) !== false){ ?>
                                        <tr>
                                            <td width="5%" align="center"><input name="userspecs[]"
                                                                                 class="checkoormore_{{$formoption['id']}}"
                                                                                 type="checkbox" id="{{$specs->id}}"
                                                                                 value="{{$specs->id}}"
                                                                                 @if(is_array($useroptionselected) && in_array($specs->id, $useroptionselected)) checked @endif>
                                            </td>
                                        <?php }
                                        if (strpos($formoption[ 'name' ], $mustselect1) !== false){

                                            if (strpos($formoption[ 'name' ], $childtrailers) !== false) {

                                                $child_product = '<a href="#" id="add-item-new" data-item-id="' . $specs->id . '" title="View/Edit Child Order"><i class="fa">&#xf013;</i></a>';

                                                if (strpos($specs->description, 'No Trailer') === false) {

                                                    $viewchild = '<span>' . $child_product . '</span>';
                                                }

                                            }
                                            ?>
                                        <tr>
                                            <td width="5%" align="center"><input name="userspecs[]"
                                                                                 class="check_{{$formoption['id']}}"
                                                                                 type="checkbox" id="{{$specs->id}}"
                                                                                 value="{{$specs->id}}"
                                                                                 @if((is_array($useroptionselected) && in_array($specs->id, $useroptionselected)) || $parent_model_options_id == $model_option_id) checked @endif>
                                            </td>
                                        <?php }
                                        if (strpos($formoption[ 'name' ], $mustselect1or0) !== false){
                                            ?>
                                        <tr>
                                            <td width="5%" align="center"><input name="userspecs[]"
                                                                                 class="check_{{$formoption['id']}}"
                                                                                 type="checkbox" id="{{$specs->id}}"
                                                                                 value="{{$specs->id}}"
                                                                                 @if(is_array($useroptionselected) && in_array($specs->id, $useroptionselected)) checked @endif >
                                            </td>
                                        <?php } if (strpos($formoption[ 'name' ],
                                                $mustselect0ormore) !== false){ ?>
                                        <tr>
                                            <td width="5%" align="center"><input name="userspecs[]"
                                                                                 class="checkoormore_{{$formoption['id']}}"
                                                                                 type="checkbox" id="{{$specs->id}}"
                                                                                 value="{{$specs->id}}"
                                                                                 @if(is_array($useroptionselected) && in_array($specs->id, $useroptionselected)) checked @endif >
                                            </td>
                                        <?php }  if (strpos($formoption[ 'name' ], $selectAll) !== false){ ?>
                                        <tr>
                                            <td width="5%" align="center"><input name="userspecs[]"
                                                                                 class="checkall_{{$formoption['id']}}"
                                                                                 type="checkbox" id="{{$specs->id}}"
                                                                                 value="{{$specs->id}}"
                                                                                 @if(is_array($useroptionselected) && in_array($specs->id, $useroptionselected)) checked @endif>
                                            </td>
                                            <?php }
                                                $uselects = json_decode($order->data);

                                                $model_option_id = $specs->id;
                                                if ($parent_model_options_id == $model_option_id) {


                                                    $specs->dealer_cost = (float)$specs->dealer_cost;

                                                    $dealer = ($percentage / 100) * (float)$specs->dealer_cost;
                                                    $dealerPercent = ($dealer) + (float)($specs->dealer_cost) + $child_price;


                                                    $retail = ($userretailpercentage / 100) * (float)$specs->retail_price;
                                                    $retailPercent = ($retail) + (float)($specs->retail_price) + $child_retail_price;
                                                } else {

                                                    $enchinecheck = strpos($formoption[ 'name' ], "Engine");
                                                    if ($enchinecheck == true) {

                                                        $dealer = ($engineper / 100) * (float)$specs->dealer_cost;
                                                        $dealerPercent = ($dealer) + (float)($specs->dealer_cost);

                                                        $retail = ($retailengineper / 100) * (float)$specs->retail_price;
                                                        $retailPercent = ($retail) + (float)($specs->retail_price);
                                                    } else {

                                                        $dealer = ($percentage / 100) * (float)$specs->dealer_cost;
                                                        $dealerPercent = ($dealer) + (float)($specs->dealer_cost);

                                                        $retail = ($userretailpercentage / 100) * (float)$specs->retail_price;
                                                        $retailPercent = ($retail) + (float)($specs->retail_price);

                                                    }
                                                }



                                                /*$dealer = ($percentage / 100) * (float)$specs->dealer_cost;
                                                       $dealerPercent = ($dealer) + (float)($specs->dealer_cost);

                                                       $retail = ($userretailpercentage / 100) * (float)$specs->retail_price;
                                                       $retailPercent = ($retail) + (float)($specs->retail_price);
                                                       $dealerPercentold ="";
                                                       $retailPercentold = "";
                                                       foreach ($uselects as $uselect)
                                                       {


                                                           if($uselect->id == $specs->id)
                                                           {
                                                               $dealerold = ($percentage / 100) * (float)$uselect->dealer_cost;
                                                               $dealerPercentold = ($dealerold) + (float)($uselect->dealer_cost);

                                                               $retailold = ($userretailpercentage / 100) * (float)$uselect->retail_price;
                                                               $retailPercentold = ($retailold) + (float)($uselect->retail_price);
                                                               break;
                                                           }

                                                       }*/
                                                $specstake_percent = ($specs->take_percent * 100);

                                                $take_percent = number_format($specstake_percent, 2);
                                                ?>
                                            <td>{{$specs->description}} <?php echo htmlspecialchars_decode($show_clip_images) ?><?php echo htmlspecialchars_decode($viewchild) ?> @if(!empty($desc->solid_color))
                                                    <span  class="colorsolid" style="background-color:{{ $specs->description }};"></span>
                                                @endif</td>
                                            <td>{{$specs->part_number}}</td>
                                            <td>{{ $take_percent}}</td>

                                            <td class="text-right" id="dealer_column"
                                                style="display: none;">
                                                ${{number_format((float)$dealerPercent,2,'.',',')}}</td>
                                            <td class="text-right" id="oldretail_column"
                                            >${{number_format((float)$retailPercent,2,'.',',')}}</td>

                                        </tr>

                                    @endforeach

                                @endforeach
                                <input type="hidden" name="percentage" id="percentage" value="{{$percentage}}"/>
                                <input type="hidden" name="userretailpercentage" id="userretailpercentage"
                                       value="{{$userretailpercentage}}"/>
                                <input type="hidden" name="user_ids" id="user_ids" value="{{$orders[0]->user_id}}"/>
                                <input type="hidden" name="model_name" id="model_name"
                                       value="{{$orders[0]->model}}"/>
                                <input type="hidden" name="model_id" id="model_id"
                                       value="{{$orders[0]->model_id}}"/>
                                <input type="hidden" name="dc_id" id="dc_id"
                                       value="{{$orders[0]->dc_id}}"/>
                                <input type="hidden" name="idBoats" id="idBoats"
                                       value="{{$orders[0]->mfg}}"/>

                                <thead class="thead-dark">
                                <tr>
                                    <th id="header_custom" colspan="6">Miscellaneous Items</th>
                                </tr>
                                <tr>
                                    <td width="5%" align="center"></td>
                                    <td><strong>Description</strong></td>
                                    <td><strong>Part Number</strong></td>
                                    <td><strong></strong></td>
                                    <td class="" id="oldretail_column"><strong>Retail Price</strong></td>

                                </tr>
                                @foreach($customboatitems as $customboatitems)
                                    <tr class="data-row row1" data-id="{{$customboatitems->id}}"
                                        id="specs_{{$customboatitems->id}}">
                                        <td width="5%" align="center" class="align-middle"><a href="javascript:;"
                                                                                              id="edit-miscellaneous-item"
                                                                                              {{--data-toggle="modal" data-target=""--}}
                                                                                              data-item-id="{{$customboatitems->id}}"
                                                                                              style="margin: 0 auto;display: inline;cursor: pointer"
                                                                                              title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a
                                                id="delete-custom-item" data-item-id="{{$customboatitems->id}}"
                                                title="Delete"><i class="fas fa-trash"></i></a></td>

                                        <td class="align-middle description">{{$customboatitems->description}}</td>
                                        <td class="align-middle part">{{$customboatitems->part_number}}</td>
                                        <td><strong>&nbsp;</strong></td>
                                        <td style="display: none;" class=""
                                            id="dealer_column">&nbsp;
                                        </td>
                                        <td class="align-middle dealer_pricecustom text-right" id="oldretail_column">
                                            ${{number_format((float)$customboatitems->price,2,'.',',')}}</td>


                                    </tr>


                                @endforeach

                            </table>
                            <div class="text-center">
                                       <span class="btn black-btn"
                                             id="add_custom">Add Custom</span>
                            </div><br>
                            <div class="text-center">
                                <button name="up" value="close" type="submit"
                                        class="btn green-btn update-form-for-admin"
                                        id="update-form">Update and Close
                                </button>
                                <button name="up" value="stay" type="submit"
                                        class="btn green-btn update-form-for-admin"
                                        id="update-form">Update
                                </button>
                                <button type="button" class="btn red-btn" id="cancel">Cancel</button>
                            </div>
                            </form>
                        @endforeach
                    </div>

                    <div class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'generalnotes-tab' ? 'show active' : '' }}"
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
                                            <td>{{--<a id="edit-notes" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                                                &nbsp;
                                                <a title="Delete" href="javascript:;"
                                                   onclick="return  deleteGeneralNotesRow($(this), {{ $count }})"
                                                   id="notes-delete">
                                                    <i class="fas fa-trash"></i>
                                                </a></td>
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

                    <div class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'adminnotes-tab' ? 'show active' : '' }}"
                         id="adminnotes" role="tabpanel" aria-labelledby="adminnotes-tab">
                        <div id="adminnotes_details" class="col-md-12">
                            <div class="table-responsive">
                                <div class="">
                                    <span><strong>Notes</strong></span>
                                    <button  class="btn green-btn btn-main" href="#"
                                             id="add_admin_notes">Add
                                        Note
                                    </button>
                                </div>
                                <br>
                                <table class="table table-on-create" id="adminotes-table">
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

                                    @foreach($adminnotes as $value => $option)
                                        {{--  {{ dump($data[$value]) }}--}}
                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td>{{--<a id="edit-notes" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                                                &nbsp;
                                                <a title="Delete" href="javascript:;"
                                                   onclick="return  deleteAdminNotesRow($(this), {{ $count }})"
                                                   id="notes-delete">
                                                    <i class="fas fa-trash"></i>
                                                </a></td>
                                            <td class="c">{{ $count }}</td>
                                            <td style="display: none;"
                                                class="result_id">{{ $option->id}}</td>
                                            <td class="created_from"><?php echo date('m/d/Y',
                                                    strtotime($option->created_at)); ?></td>
                                            @php
                                                $userTz = auth()->user()->timezone ?? config('app.timezone');
                                            @endphp

                                            <td class="created_from">
                                                {{ \Carbon\Carbon::parse($option->created_at,'UTC')->timezone($userTz)->format('Y-m-d H:i:s') }}
                                            </td>
                                            <td class="notes_desc preserveLines">{{$option->notes}}</td>

                                                <?php $count++; ?>
                                        </tr>
                                    @endforeach

                                </table>
                            </div>
                        </div>

                        <div class="modal fade" id="addadmin_notes" tabindex="-1" role="dialog"
                             aria-labelledby="addadmin_notes-label"
                             aria-hidden="true">
                            <div class="modal-dialog modal-sm" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="add_notes-label">Add Note</h5>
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
                                                       for="modal-input-admin-id">Note:</label>
                                                <textarea class="form-control rounded-0 preserveLines"
                                                          name="adminnote-description"
                                                          id="adminnote-description" rows="10"></textarea>
                                            </div><!-- /desc -->

                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn green-btn" id="adminnote-submit"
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


                    <div
                            class="tab-pane fade {{ (old('tab') ?? session('tab')) == 'history-tab' ? 'show active' : '' }}"
                            id="history" role="tabpanel" aria-labelledby="history-tab">


                        <h3>Order Logs</h3>
                        <table class="table" width="100%">
                            <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Description</th>
                                <th scope="col">User</th>
                                <th scope="col">Agent</th>
                                <th scope="col">IP</th>
                                <th scope="col">DateTime</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($orderlogs as $key => $log)
                                <tr>
                                    <td>
                                        {{$log->id}}
                                    </td>
                                    <td><?php echo html_entity_decode($log->subject); ?></td>
                                    <td>{{ $log->user_id }}</td>
                                    <td class="text-danger">{{ $log->agent }}</td>
                                    <td class="text-warning">{{ $log->ip }}</td>


                                    <td>
                                            <?php
                                            $userTz = auth()->user()->timezone ?? config('app.timezone');

                                            echo \Carbon\Carbon::parse($log->created_at, 'UTC')
                                                ->timezone($userTz)
                                                ->format('F j, Y, g:i a');
                                            ?>
                                    </td>


                                </tr>

                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Attachment Modal -->
                <div class="modal fade" id="add-new-modal_invoice" tabindex="-1" role="dialog"
                     aria-labelledby="add-modal-label"
                     aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="edit-modal-label_invoice">Add New Invoice Item</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                        aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="add-form" class="form-horizontal" method="POST" action="">
                                <div class="modal-body" id="attachment-body-content">
                                    <div class="card text-white bg-dark mb-0">
                                        <div class="card-body">
                                            <!-- desc -->
                                            <div class="form-group">
                                                <label class="col-form-label"
                                                       for="modal-description">Description</label>
                                                <input type="text" name="modal-description" class="form-control"
                                                       id="modal-description" required>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label" for="modal-amount">Amount</label>
                                                <input type="number" name="modal-amount" class="form-control"
                                                       id="modal-amount" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="currency_invoice" class="col-form-label">Currency</label>

                                                <select class="form-control" id="currency_invoice"
                                                        name="currency_invoice" required>
                                                    <option value=""></option>
                                                    <option value="usd">USD</option>
                                                    <option value="aud">AUD</option>

                                                </select>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn green-btn" id="add-submit_invoice"
                                            data-dismiss="modal">Submit
                                    </button>
                                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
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
                            <form id="add-form-child" class="needs-validation" class="form-horizontal" method="POST"
                                  action="">
                                <div class="modal-body" id="attachment-body-content">

                                    <input type="hidden" id="user_percentage" value="<?=$percentage?>">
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
                                                <label class="col-form-label"
                                                       for="modal-input-desc-new">Description</label>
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
                                                <input type="text" name="modal-input-part-number-new"
                                                       class="form-control"
                                                       id="modal-input-part-number-new" required>
                                            </div>
                                            <!-- /part_number -->
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn green-btn" id="add-submit-custom"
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
                                                <label class="col-form-label"
                                                       for="modal-input-desc-new">Description</label>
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
                                    <button type="submit" class="btn green-btn" id="edit-miscellaneous-submit"
                                            data-dismiss="modal">Update
                                    </button>
                                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!--                <div class="modal fade" id="ShowInvoiceSelect" tabindex="-1"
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
                                    <label for="name"><strong>Select Banking</strong></label>

                                    <select name="selectinvoice" class="form-control" id="selectinvoice" required>

                                        <option value="">Select</option>
                                        <option value="SWIFT">USD</option>
                                        <option value="BSB">AUD</option>
                                    </select>
                                </div>

                                @if( @$invoice->exchange_rate != "" && @$invoice->exchange_rate > 0)

                    <div class="form-group">
                        <label for="name"><strong>Select Exchange Rate</strong></label>

                        <select name="selectexchange" class="form-control" id="selectexchange" required>

                            <option value="">Select</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="name"><strong>Show Currency</strong></label>

                        <select name="showcurrency" class="form-control" id="showcurrency" required>

                            <option value="">Select</option>
                            <option value="1">Yes</option>
                            <option value="0">No</option>
                        </select>
                    </div>

@endif

                <div class="modal-footer">
                    <button type="button" class="btn green-btn" id="invoicedcsubmit">Submit
                    </button>
                    <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>-->

            </div>
            <div id="jsScroll" class="scroll" onclick="scrollToTop();">
                <i class="fa fa-angle-up"></i>
            </div>
        </div>
    </div>
    @push('scripts')
        {{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>--}}
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script src="https://cdn.jsdelivr.net/clipboard.js/1.5.12/clipboard.min.js"></script>

        <script src='https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.5/jquery-ui.min.js'></script>
        <script>
            $(document).ready(function () {
                // Store active tab on click
                $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                    const tabId = $(e.target).attr('id');
                    const group = $(e.target).data('tab-group') || 'tab';

                    $.post('/set-tab-session', {
                        _token: '{{ csrf_token() }}',
                        group: group,
                        tab: tabId
                    });
                });

                // Restore main tab (or default to home-tab)
                @php
                    $mainTab = session('tab', 'home-tab');
                @endphp
                $('#{{ $mainTab }}').tab('show');

            });

            function deleteAdminNotesRow(_this, count) {

                var conf = confirm("Are you sure you want to Delete Notes ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var note_id = row.children(".result_id").text();




                    $(_this).closest('tr').remove();


                    $.ajax({
                        url: '/adminnotes/delete-notes',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'note_id': note_id,
                            'order_id' : {{$orders[0]->order_id}},
                            'type': 'quote',
                        },
                        success: function (result) {

                            alert('Note Deleted');
                            var ncount = $('#adminnotescount').text().replace('(', '');

                            ncount = ncount.replace(')', '');

                            var ncounttotal = parseInt(ncount) - parseInt(1);

                            $('#adminnotescount').text('(' + ncounttotal + ')');

                        }
                    });

                }
            }
            function deleteAttachmentInvoice(_this, options, count) {

                var conf = confirm("Are you sure you want to Delete Admin Invoice ID: " + count + '?');

                if (conf == true) {


                    var row = $(_this).closest(".data-row");


                    var attachment_id = row.children(".result_id").text();

                    var order_id = {{$orders[0]->order_id}};

                    $(_this).closest('tr').remove();

                    $.ajax({
                        url: '/admininvoice/delete-admininvoice',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'attachment_id': attachment_id,
                            'order_id': order_id,
                        },
                        success: function (result) {

                        }
                    });

                }
            }


            $(document).on('click', "#add_admin_notes", function () {

                $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#addadmin_notes').modal(options);
            });

            $('#add_admin_notes').on('hide.bs.modal', function () {
                $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                $("#edit-form").trigger("reset");
            })

            $('#adminnote-submit').on('click', function () {

                var note_desc = $("#adminnote-description").val();

                if (note_desc == "") {
                    alert('Please enter description');
                    return false;
                }

                $.ajax({
                    url: '/adminnotes/add-new-note',
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        'order_id' : {{$orders[0]->order_id}},
                        'note_desc': note_desc,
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
                            '<td><!-- <a id="edit-notes" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> --> &nbsp;' +
                            '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAdminNotesRow($(this), ' + table_counter + ')" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash"></i></a></td>' +
                            '<td class="c">' + table_counter + '</td>' +
                            '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                            '<td class="created_date">' + finalDate + '</td>' +
                            '<td class="created_by">' + result.name + '</td>' +
                            '<td id="notes_desc" class="notes_desc preserveLines" data-value="' + result + '">' + result.notes + '</td>' +
                            '</tr>';

                        $("#adminnote-description").val('');
                        $('#adminotes-table').append(html);

                        var ncount = $('#adminnotescount').text().replace('(', '');

                        ncount = ncount.replace(')', '');

                        var ncounttotal = parseInt(ncount) + parseInt(1);

                        $('#adminnotescount').text('(' + ncounttotal + ')');

                    }
                });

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
                        'order_id' : {{$orders[0]->order_id}},
                        'note_desc': note_desc,
                        'user_id': {{$orders[0]->user_id}},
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
                            '<td><!-- <a id="edit-notes" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> --> &nbsp;' +
                            '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAdminNotesRow($(this), ' + table_counter + ')" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash"></i></a></td>' +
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

            //uses classList, setAttribute, and querySelectorAll
            //if you want this to work in IE8/9 youll need to polyfill these
            (function () {
                var d = document,
                    accordionToggles = d.querySelectorAll('.js-accordionTrigger'),
                    setAria,
                    setAccordionAria,
                    switchAccordion,
                    touchSupported = ('ontouchstart' in window),
                    pointerSupported = ('pointerdown' in window);

                skipClickDelay = function (e) {
                    e.preventDefault();
                    e.target.click();
                }

                setAriaAttr = function (el, ariaType, newProperty) {
                    el.setAttribute(ariaType, newProperty);
                };
                setAccordionAria = function (el1, el2, expanded) {
                    switch (expanded) {
                        case "true":
                            setAriaAttr(el1, 'aria-expanded', 'true');
                            setAriaAttr(el2, 'aria-hidden', 'false');
                            break;
                        case "false":
                            setAriaAttr(el1, 'aria-expanded', 'false');
                            setAriaAttr(el2, 'aria-hidden', 'true');
                            break;
                        default:
                            break;
                    }
                };
                //function
                switchAccordion = function (e) {
                    e.preventDefault();
                    var thisAnswer = e.target.parentNode.nextElementSibling;
                    var thisQuestion = e.target;
                    if (thisAnswer.classList.contains('is-collapsed')) {
                        setAccordionAria(thisQuestion, thisAnswer, 'true');
                    } else {
                        setAccordionAria(thisQuestion, thisAnswer, 'false');
                    }
                    thisQuestion.classList.toggle('is-collapsed');
                    thisQuestion.classList.toggle('is-expanded');
                    thisAnswer.classList.toggle('is-collapsed');
                    thisAnswer.classList.toggle('is-expanded');

                    thisAnswer.classList.toggle('animateIn');
                };
                for (var i = 0, len = accordionToggles.length; i < len; i++) {
                    if (touchSupported) {
                        accordionToggles[i].addEventListener('touchstart', skipClickDelay, false);
                    }
                    if (pointerSupported) {
                        accordionToggles[i].addEventListener('pointerdown', skipClickDelay, false);
                    }
                    accordionToggles[i].addEventListener('click', switchAccordion, false);
                }
            })();

            $('#sel1').select2();
            $('#users').select2();
            $('#bank_account').select2();
            $('#invoice_category').select2();
            $('#invoice_remittance_bankaccount').select2();
            $('#invoice_supplier_name').select2({
                tags: true,
            });

            $('#edit_invoice_supplier_name').select2({
                tags: true,
            });
            new Clipboard('.copy-text');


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
            $('#selectcurrency').select2({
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
            @if( @$invoice->exchange_rate != "")
            $('#selectexchange').select2({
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
            @endif
            /*  $('#selectinvoice').select2({
                     multiple: true,
                     closeOnSelect: true,
                     allowClear : true,
                     placeholder: "Select"
                 })*/
            /**
             * for showing edit item popup
             */
            $(document).on('click', "#edit-transaction-item", function () {
                $(this).addClass('edit-transaction-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                var options = {
                    'backdrop': 'static'
                };
                $('#edit-modal-transaction').modal(options)
            });

            $(document).on('click', "#convert_to_invoice", function () {

                if (confirm("Are you sure you want to Convert Quote ID: {{$orders[0]->order_id}} to Order?")) {
                    $.ajax({
                        url: '/boatquote/ConvertoInvoice',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            'order_id': {{$orders[0]->order_id}},
                        },
                        success: function (result) {

                            window.location.href = "/admindashboard/quoteindex";
                        }
                    });
                }

            });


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

                    $("#pdfdownload").attr("href", "/product-orders/{{$order->order_id}}/pdfquote?showdealer=1");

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
                    $("#pdfdownload").attr("href", "/product-orders/{{$order->order_id}}/pdfquote?showdealer=0");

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

                    $("#pdfdownload").attr("href", "/product-orders/{{$order->order_id}}/pdfquote?showdealer=2");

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

                    $("#pdfdownload").attr("href", "/product-orders/{{$order->order_id}}/pdfquote?showdealer=0");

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

            $(document).ready(function () {


                $("#reset_invoice_prefernces").on("click", function (e) {

                    $.ajax({
                        url: "{{url('invoice/dcpreferencesreset')}}",
                        type: "POST",
                        data: {
                            data: "reset",
                            order_id:{{$orders[0]->order_id}},
                            ordertype:"boat",
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            alert('Preferences Reset');
                            location.reload(true);

                        },
                        error: function (jqXHR, exception) {

                        },
                    });

                    e.preventDefault();

                })



                $(document).on('click', "#invoicepdfshow", function () {
                    /*var options = {
                           'backdrop': 'static'
                       };
                       $('#ShowInvoiceSelect').modal(options)*/

                    $.ajax({
                        url: "{{url('invoice/Getdcpreferences')}}",
                        type: "POST",
                        data: {

                            order_id: {{$orders[0]->order_id}},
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

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=1&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                            } else if (data == "BSB" && currency.length == 2) {

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=2&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            } else if (data == "SWIFT" && (currency[0] == "USD")) {

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=3&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            } else if (data == "BSB" && (currency[0] == "AUD")) {

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=4&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                            } else if (data == "SWIFT" && (currency[0] == "AUD")) {

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=5&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            } else if (data == "BSB" && (currency[0] == "USD")) {

                                window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=6&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                            }

                        },
                        error: function (jqXHR, exception) {

                        },
                    });


                });
                $("#invoice_preferences").on("submit", function (e) {


                    var dataString = $(this).serialize();


                    $.ajax({
                        url: "{{url('invoice/dcpreferences')}}",
                        type: "POST",
                        data: {
                            data: dataString,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            alert('Preferences Updated');

                        },
                        error: function (jqXHR, exception) {

                        },
                    });

                    e.preventDefault();

                })


                $(".allow_decimal").on("input", function (evt) {
                    var self = $(this);
                    self.val(self.val().replace(/[^0-9\.]/g, ''));
                    if ((evt.which != 46 || self.val().indexOf('.') != -1) && (evt.which < 48 || evt.which > 57)) {
                        evt.preventDefault();
                    }
                });

                $(document).on('click', '#show-attachment-invoiceadmin', function () {


                    //console.log($(this).data('itemId'));
                    var attachment_id = $(this).data('itemId');
                    $.ajax({
                        url: "{{url('admininvoice/GetInvoiceAttachments')}}",
                        type: "POST",
                        data: {
                            attachment_id: attachment_id,
                            _token: '{{csrf_token()}}',
                        },
                        success: function (res) {

                            window.open(res, '_blank');
                        }
                    });
                });


                $(document).on('click', "#edit-admininvoice", function () {

                    $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#edit_admininvoice').modal(options);
                });

                $('#edit_admininvoice').on('hide.bs.modal', function () {
                    $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                    $("#editadmininvoice").trigger("reset");
                    $('#edit_invoice_doc').attr('value', '');
                })

                $('#edit_admininvoice').on('show.bs.modal', function () {
                    var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");

                    // get the data
                    var admininvoice_id = el.data('item-id');

                    var category = row.children(".admininvoice_category").text();
                    var invoice_date = row.children(".admininvoice_date").text();
                    var amount = row.children(".admininvoice_amount").text();
                    var currency = row.children(".admininvoice_currency").text();
                    var supplier = row.children(".admininvoice_supplier").text();
                    var remitancedate = row.children(".admininvoice_remitdate").text();
                    var reference = row.children(".admininvoice_reference").text();
                    var bankaccount = row.children(".admininvoice_bankaccount").text();
                    var counter_id = row.children(".c").text();

                    var supplierarray = supplier.split(",");
                    $('#edit_invoice_supplier_name').val('');
                    $.each(supplierarray, function (i) {

                        $('#edit_invoice_supplier_name')
                            .append($("<option selected></option>")
                                .attr("value", supplierarray[i])
                                .text(supplierarray[i]));

                    });
                    // fill the data in the input fields
                    $("#edit_invoice_category").val(category);
                    // $("#modal_edit_labor_item").val(labor_item);
                    $("#edit_invoice_date").val(invoice_date);
                    $("#edit_invoice_amount").val(amount);
                    $("#edit_invoice_currency").val(currency);
                    $("#edit_invoice_remittance_date").val(remitancedate.trim());
                    $("#edit_invoice_remittance_reference").val(reference);
                    $("#edit_invoice_remittance_bankaccount").val(bankaccount);
                    $("#adminicounter_id").val(counter_id);


                    $("#admininvoice_id").val(admininvoice_id);


                });


                $('#admininvoice-edit').on('click', function (event) {


                    var counter_id = $("#adminicounter_id").val();
                    var datanew = new FormData(document.getElementById("editadmininvoice"));

                    $.ajax({
                        url: "{{url('admininvoice/editInvoiceItem')}}",
                        type: "POST",
                        data: datanew,
                        enctype: 'multipart/form-data',
                        processData: false,  // tell jQuery not to process the data
                        contentType: false,   // tell jQuery not to set contentType
                        dataType: 'json',
                        success: function (res) {

                            var JSONArray = $.parseJSON(res.invoice_supplier_name);
                            JSONArray.join(',');

                            var check1 = res.invoice_remittance_date.includes("1970");
                            if (check1 === true) {
                                res.invoice_remittance_date = '';
                            }
                            $("#tradmininvoice_" + counter_id).html('' +
                                '<td><a id="edit-admininvoice" href="javascript:;" data-item-id="' + res.id + '" title="Edit" class=""><i class="fas fa-edit"></i></a> <a title="Delete" href="javascript:;" onclick="return  deleteAttachmentInvoice($(this),' + res.id + ' , ' + counter_id + ')" id="attachment-delete"><i class="fas fa-trash"></i></a></td>' +
                                '<td class="c">' + counter_id + '</td>' + '<td style="display: none;" class="result_id">' + res.id + '</td>' + '<td class="admininvoice_category">' + res.invoice_category + '</td>' + '<td class="admininvoice_date">' + res.invoice_date.split(",")[0] + '</td>' + '<td class="admininvoice_amount">' + res.invoice_amount + '</td>' + '<td class="admininvoice_currency">' + res.invoice_currency + '</td>' + '<td class="admininvoice_supplier">' + JSONArray + '</td>' + '<td class="admininvoice_remitdate">' + (res.invoice_remittance_date.split(",")[0] || "") + '</td>' + '<td class="admininvoice_reference">' + (res.invoice_remittance_reference || "") + '</td>' + '<td class="admininvoice_bankaccount">' + (res.invoice_remittance_bankaccount || "") + '</td>' +
                                '<td class="admininvoice_doc"><a id="show-attachment-invoiceadmin" data-item-id="' + res.id + '" title="' + res.invoice_doc_original + '" >' + res.invoice_doc_original + '</a></td>'
                            );

                        }
                    });
                    event.preventDefault();
                });


                $('#confdate').on('click', function (e) {

                    e.preventDefault();
                    $('#popupconf').css('display', 'block');
                    window.location = "edit#popupconf";

                });

                $('#popupconf').on('click', function (e) {

                    e.preventDefault();
                    $('#popupconf').css('display', 'none');
                    //window.location = "";

                });

                $('#closeconf').on('click', function (e) {

                    window.location = "";
                    e.preventDefault();
                    return false;
                });

                $('#edit-modal-transaction').on('hide.bs.modal', function () {
                    $('.edit-transaction-trigger-clicked').removeClass('edit-transaction-trigger-clicked')
                    $("#edittransactionoptions").trigger("reset");
                });

                // on modal show
                $('#edit-modal-transaction').on('show.bs.modal', function () {
                    var el = $(".edit-transaction-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    // get the data

                    var transaction_id = el.data('item-id');
                    var dateadded = row.children(".date_added").text();
                    var paymenthod = row.children(".paymentmethod").text();
                    var transactionid = row.children(".transactionid").text();
                    var bankaccountid = row.children(".bankaccountid").text();
                    var internal_reference = row.children(".internal_reference").text();

                    // fill the data in the input fields
                    $("#modal-input-date").val(dateadded);
                    $("#modal-input-paymentmethod").val(paymenthod);
                    $("#modal-input-transactionid").val(transactionid);
                    $("#modal-transaction_id").val(transaction_id);
                    $("#modal-internalreference").val(internal_reference);
                    $("#bank_account_modal").val(bankaccountid);


                });

                $('#edit-submit-transaction').on('click', function (event) {

                    var el = $(".edit-transaction-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    var date_added = $("#modal-input-date").val();
                    var paymentmethod = $("#modal-input-paymentmethod").val();
                    var transaction_id = $("#modal-input-transactionid").val();

                    var transactionid = $("#modal-transaction_id").val();

                    var bankaccountid = $("#bank_account_modal").val();
                    var internal_reference = $("#modal-internalreference").val();

                    if (bankaccountid == "") {
                        alert("Please Select one Bank Account");
                        return false;
                        event.preventDefault();
                    }
                    if (internal_reference == "") {
                        alert("Please enter Internat Invoice Refrence");
                        return false;
                        event.preventDefault();
                    }

                    var datanew = new FormData(document.getElementById("edittransactionoptions"));
                    datanew.append('transactionid', transactionid);
                    datanew.append('date_added', date_added);
                    datanew.append('paymentmethod', paymentmethod);
                    datanew.append('transaction_id', transaction_id);
                    datanew.append('bankaccountid', bankaccountid);
                    datanew.append('internal_reference', internal_reference);

                    $.ajax({
                        url: "{{url('TransactionsBoat/edit')}}",
                        type: "POST",
                        data: datanew,
                        enctype: 'multipart/form-data',
                        processData: false,  // tell jQuery not to process the data
                        contentType: false,   // tell jQuery not to set contentType
                        dataType: 'json',
                        success: function (res) {

                            row.children(".date_added").text(date_added);
                            row.children(".paymentmethod").text(paymentmethod);
                            row.children(".transactionid").text(transaction_id);

                            row.children(".internal_reference").text(internal_reference);
                            location.reload(true);
                        }
                    });
                    event.preventDefault();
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
                    var showexchange = 0;
                    var showcurrency = 1;
                    @if( @$invoice->exchange_rate != "")


                    var exchange = $("#selectexchange").val();
                    if (exchange == "") {
                        alert('Please select Exchange Rate');
                        return false;
                        e.preventDefault();

                    }
                    showexchange = exchange;


                    if (showcurrency == "") {
                        alert('Please select Currency');
                        return false;
                        e.preventDefault();

                    }
                    showcurrency = $("#showcurrency").val();
                    @endif


                    if (data == "SWIFT" && currency.length == 2) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=1&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                    } else if (data == "BSB" && currency.length == 2) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=2&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                    } else if (data == "SWIFT" && (currency[0] == "USD")) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=3&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                    } else if (data == "BSB" && (currency[0] == "AUD")) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=4&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                    } else if (data == "SWIFT" && (currency[0] == "AUD")) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=5&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                    } else if (data == "BSB" && (currency[0] == "USD")) {

                        window.open('/admindashboard/{{$orders[0]->order_id}}/invoicepdf?show=6&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                    }


                    // $('#selectinvoice').val([]).trigger('change');
                    $('#ShowInvoiceSelect').modal('hide');


                });

                $(document).on('click', "#sendinvoice", function (e) {
                    var selected_action = $('#invoiceemail option:selected').val();
                    <?php if(@$preferences->selectinvoice  == "") { ?>
                    alert('Please add DC Invoice Preferences');
                    return false;
                    <?php } ?>


                    if (selected_action == 0) {
                        alert('Please Select any one');
                        return false;

                    }


                    $.ajax({
                        url: "{{url('send/invoiceemail')}}",
                        type: "POST",
                        data: {
                            order_id: {{$order->order_id}},
                            user_id: {{$order->user_id}},
                            selected: selected_action,
                            total_due: $('#upper_total_due').text().replace("$", "").replace(',', ''),
                            balance_due: $('#show_balance_amount').text().replace("$", "").replace(',', ''),
                            created_on: '{{$order->created_at}}',
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                        }
                    });


                });


                $(document).on('click', "#marketplaceverified", function (e) {
                    var isChecked = $("#marketplaceverified").is(":checked");
                    if (isChecked) {

                        if (!confirm("Are you sure you want to Verify")) {

                            e.preventDefault();
                            return false;
                        } else {


                            $.ajax({
                                url: "{{url('MarkeplaceAdmin/AddtoVerified')}}",
                                type: "POST",
                                data: {
                                    order_id: {{$order->order_id}},
                                    checked: 1,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {

                                }
                            });
                        }

                    } else {

                        if (!confirm("Are you sure you want to Remove Verified")) {

                            e.preventDefault();
                            return false;
                        } else {


                            $.ajax({
                                url: "{{url('MarkeplaceAdmin/AddtoVerified')}}",
                                type: "POST",
                                data: {
                                    order_id: {{$order->order_id}},
                                    checked: 0,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {

                                }
                            });
                        }


                    }

                })

                $('#update-marketprice').on('click', function () {


                    var market_price = $('#marketplaceprice').val();

                    $.ajax({
                        url: "{{url('marketplace/AddtoMarketprice')}}",
                        type: "POST",
                        data: {
                            order_id: {{$order->order_id}},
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

                })

                $('#add-form-custom').on('click', '#add-submit-custom', function (event) {
                    //event.preventDefault();

                    var descnew = $('input[name="modal-input-desc-new"]').val();
                    var dealernew = $('input[name="modal-input-dealer_price-new"]').val();
                    var partnew = $('input[name="modal-input-part-number-new"]').val();
                    var order_id = {{$order->order_id}};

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
                    //e.preventDefault();

                    var el = $(".edit-miscellaneous-item-trigger-clicked"); // See how its usefull right here?
                    var row = el.closest(".data-row");
                    var model_spec_id = el.data('item-id');

                    var part_desc = row.children(".description").text();
                    var retail_price = row.children(".dealer_pricecustom").text().replace(',', '');
                    let finalPrice = retail_price.replace('$', '');
                    var part_number = row.children(".part").text();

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
                                '<td class="align-middle">' +
                                '<a id="edit-miscellaneous-item" data-item-id="' + model_option_spec_id + '"  title="Edit">' +
                                '<i class="fas fa-edit"></i></a>&nbsp;&nbsp;&nbsp;' +
                                '<a id="delete-custom-item" data-item-id="' + model_option_spec_id + '"  title="Delete" >' +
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
                                order_id: {{$order->order_id}},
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


                $('#update-transfer').on('click', function (e) {
                    var selected_user = $('#users option:selected').val();
                    var selected_action = $('#action option:selected').val();
                    var selected_username = $('#users option:selected').text();
                    if (selected_action == "") {
                        alert('Please Select to Transfer/Copy');
                        return false;
                    }
                    if (selected_user == "") {
                        alert('Please Select a User');
                        return false;
                    }
                    if (confirm("Are you sure you want to " + selected_action + " this order?")) {
                        $.ajax({
                            url: "{{url('product/UpdateTransfer')}}",
                            type: "POST",
                            data: {
                                order_id: <?= $order->order_id ?>,
                                selected_user: selected_user,
                                selected_action: selected_action,
                                selected_username: selected_username,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {
                                $("#tsucess").css("display", "block");
                                $('#tsucess').html('<p>Order Transfered to ' + selected_username + '</p>');
                                // return false;
                            }
                        });

                        var delay = 300;
                        setTimeout(function () {
                            window.location = '/admindashboard';
                        }, delay);
                    }
                    e.preventDefault();
                });
                $(document).on('click', "#add-item", function () {
                    var options = {
                        'backdrop': 'static'
                    };
                    $('#add-new-modal_invoice').modal(options)
                })
                $('#add-new-modal_invoice').on('show.bs.modal', function () {
                    $('#add-submit_invoice').on('click', function (event) {
                        let description = $('input[name="modal-description"]').val();
                        let amount = $('input[name="modal-amount"]').val();
                        let currency = $("#currency_invoice").val();

                        if (description.length == '') {
                            alert('Please Enter Description')
                            return false;
                        }
                        if (amount.length == '') {
                            alert('Please Enter Amount')
                            return false;
                        }
                        if (currency == '') {
                            alert('Please Select Currency');
                            $("#currency_invoice").focus();
                            return false;
                        }

                        // $('input[name="amount[]"]').each(function (v, k) {
                        //     amount.push({
                        //         'amount': $(this).val()
                        //     })
                        // });
                        // $('input[name="description[]"]').each(function (v, k) {
                        //     description.push({
                        //         'description': $(this).val()
                        //     })
                        // });

                        $.ajax({
                            url: '{{url('invoice/invoice-items')}}',
                            type: 'POST',
                            dataType: 'json',
                            data: {
                                amount: amount,
                                description: description,
                                total_due: $('#upper_total_due').text().replace("$", "").replace(',', ''),
                                balance_due: $('#show_balance_amount').text().replace("$", "").replace(',', ''),
                                order_id: '{{ $orders[0]->order_id }}',
                                currency: currency,
                            },
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function (res) {
                                alert('Invoice Item Added');

                                $('#upper_total_due').html('$' + (res.total_due).toFixed(2));
                                $('#total_due').html('$' + (res.total_due).toFixed(2));
                                $('#show_balance_amount').html('$' + (res.balance_due).toFixed(2));
                                /*   $('#upper_total_due').html('$' + (res.final_amount).toFixed(2));
                                      $('#show_balance_amount').html('$' + (res.balance_amount).toFixed(2));
                                      $('#balance_amount').html('$' + (res.p_transaction).toFixed(2));*/
                                let html = ('<tr id="specs_' + res.id + '">' +
                                    '<td id="option_' + res.id + '"></td>' +
                                    '<td><input type="text" class="form-control form-control-sm" disabled value="' + res.description + '"></td>' +
                                    '<td><input type="text" class="form-control form-control-sm" disabled value="$' + res.amount + '"></td>' +
                                    '<td><input type="text" class="form-control form-control-sm" disabled value="$' + res.currency + '"></td>' +
                                    '<td><button id="delete_item" type="button" data-item-id="' + res.id + '" title="Remove an Item" class="btn btn-sm delete-invoice-item">' +
                                    '<i class="fas fa-trash"></i> </button>' +
                                    '</td>' +
                                    '</tr>');
                                $('#invoice_table > tbody >tr').eq(0).after(html)
                                location.reload();
                                event.preventDefault();
                            },
                            error: function (jqXHR, exception) {
                                if (jqXHR.status === 422) {
                                    alert('Please Fill All The Details');
                                }
                                if (jqXHR.status === 500) {
                                    alert('Please Click on Add an Invoice Button to Begin');
                                }
                            }
                        });
                    });
                });

                $(document).on('click', "#delete_item", function () {
                    $(this).addClass('delete-item-trigger-clicked');
                    var dl = $(".delete-item-trigger-clicked");
                    var row = dl.closest(".data-row");
                    var model_option_id = dl.data('item-id');
                    let invoice_id = $(this).data('item-id');

                    if (confirm("Are you sure you want to Delete Invoice: " + invoice_id + '?')) {
                        $.ajax({
                            url: "{{url('invoice/remove-items')}}",
                            type: "POST",
                            data: {
                                model_option_id: model_option_id,
                                _token: '{{csrf_token()}}',
                                order_id: '{{ $orders[0]->order_id }}',
                                invoice_id: invoice_id,
                                total_due: $('#upper_total_due').text().replace("$", "").replace(',', ''),
                                balance_due: $('#show_balance_amount').text().replace("$", "").replace(',', ''),
                            },
                            dataType: 'json',
                            success: function (res) {
                                console.log(res)
                                //alert('Model Specifications Deleted');
                                $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                $('#specs_' + model_option_id).remove();
                                //event.preventDefault();

                                $('#upper_total_due').html('$' + (res.total_due).toFixed(2));
                                $('#total_due').html('$' + (res.total_due).toFixed(2));
                                $('#show_balance_amount').html('$' + (res.balance_due).toFixed(2));
                                /*  $('#upper_total_due').html('$' + res.final_amount);
                                     $('#total_due').html('$' + res.final_amount);
                                     //$('#balance_amount').html('$'+res.res_amount);
                                     $('#balance_amount').html('$' + res.p_transaction);*/
                                location.reload();
                            }
                        });
                    }
                });

                $('#add-new-modal').on('hide.bs.modal', function () {
                    $("#add-new-modal").trigger("reset");
                })

                $('input[class^="certificate_"]').change(function (e) {

                    let code = $(this).data('value');

                    $.ajax({
                        url: '/admindashboard/' + code + '/access',
                        type: 'POST',
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (res) {
                            //console.log(res);
                        }
                    });
                    // $('#checkbox_all').prop('checked', false);
                    // var status = this.value;
                    // $.ajax({
                    //     url: "statusAdmin.html?Status=" + status,
                    //     success: function (res) {
                    //         //do something with the response
                    //     }
                    // });
                });

                // $('#myTab a[href="#{{ old('tab') }}"]').tab('show')
                $('#order').on("click", "input[class^='check']", function () {
                    //   $('.check1').not(this).prop('checked', false);

                    // if ($(this).prop('checked')) {
                    // do what you need here
                    var checkid = $(this).attr("class");
                    var classname = "checkoormore_";
                    var Selectall = 'checkall_';

                    if (checkid.indexOf(classname) != -1) {
                        //no validation for 0 or more selection
                    } else if (checkid.indexOf(Selectall) != -1) {
                        //Must Select All
                        $('.' + checkid).not(this).prop('required', true);

                    } else {
                        $('.' + checkid).not(this).prop('checked', false);
                        $('.' + checkid).not(this).prop('required', false);

                        //  alert(checkid);
                        //  }
                    }


                });

                $("#add_payment").on("submit", function (e) {
                    var dataString = $(this).serialize();

                    $.ajax({
                        url: "{{url('invoice/transactions')}}",
                        type: "POST",
                        data: {
                            data: dataString,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            // alert(JSON.stringify(res));
                            //console.log(res);
                            $('<div style="color: green;">Transaction Added successfully.</div>').insertBefore('#add_payment').delay(4000).fadeOut();

                            $('#transaction_details > tbody:first').append(res);
                            $('#add_payment')[0].reset();
                            location.reload();
                        }
                    });
                    e.preventDefault();


                });


                $('#invoice_update').on('click', function (e) {

                    var invoice_date = $('#invoice_date').val();
                    var invoice_due = $('#invoice_due').val();
                    var invoice_reference = $('#invoice_reference').val();
                    var exchange_rate = $('#exchange_rate').val();
                    var master_dealer_price = $("#master_dealer_price").val();

                    $.ajax({
                        url: "{{url('invoice/SummaryUpdate')}}",
                        type: "POST",
                        data: {
                            order_id: <?= $orders[ 0 ]->order_id ?>,
                            invoice_id: <?= $orders[ 0 ]->invoice ?>,
                            us_id: <?= $orders[ 0 ]->user_id ?>,
                            invoice_date: invoice_date,
                            invoice_due: invoice_due,
                            invoice_reference: invoice_reference,
                            exchange_rate: exchange_rate,
                            master_dealer_price: master_dealer_price,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {
                            // alert(JSON.stringify(res));

                            $("#add_invoice").html("<div style='color: green;''>Invoice Details are Updated!</div>").delay(4000).fadeOut();

                            // alert("Invoice Details are Updated!");

                            location.reload();
                        }
                    });


                    e.preventDefault();


                });


                $('.delete_transaction').on('click', function (e) {
                    var bid = this.id;

                    var result = bid.split('_');
                    if (confirm("Are you sure you want to Delete Transaction ID: " + result[1] + '?')) {
                        $.ajax({
                            url: "{{url('transactions/delete')}}",
                            type: "POST",
                            data: {
                                data: bid,
                                order_id: <?= $orders[ 0 ]->order_id ?>,
                                invoice_id: <?= $orders[ 0 ]->invoice ?>,
                                us_id: <?= $orders[ 0 ]->user_id ?>,
                                tamount: <?= $orders[ 0 ]->total_amount ?>,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {

                                if (res === "no") {
                                    alert("Please Delete Refund Transaction First");
                                    //return false;
                                    location.reload();
                                }
                                // alert(JSON.stringify(res))
                                //console.log(res);
                                location.reload();
                                $('#trans' + result[1]).remove();
                                $('#show_balance_amount').html('$' + (res).toFixed(2));
                            }
                        });
                        e.preventDefault();
                    }
                });

                $('.refund_transaction').on("click", function (e) {

                    var bid = this.id;

                    var result = bid.split('_');

                    if (confirm("Are you sure you want to Refund ID: " + result[1] + '?')) {
                        $.ajax({
                            url: "{{url('transactions/refund')}}",
                            type: "POST",
                            data: {
                                data: bid,
                                order_id: <?= $orders[ 0 ]->order_id ?>,
                                invoice_id: <?= $orders[ 0 ]->invoice ?>,
                                us_id: <?= $orders[ 0 ]->user_id ?>,
                                tamount: <?= $orders[ 0 ]->total_amount ?>,
                                _token: '{{csrf_token()}}',
                            },
                            dataType: 'json',
                            success: function (res) {

                                // alert(JSON.stringify(res))
                                //console.log(res);
                                $('#transrefund' + result[1]).remove();
                                $('#show_balance_amount').html('$' + (res).toFixed(2));
                                location.reload();
                            }
                        });

                        //$("#transaction_details tr:eq(2)").remove();

                        e.preventDefault();
                    }
                });


                $('#editorder').on('click', '#cancel', function () {
                    $(location).prop('href', '{{ '/admindashboard' }}');
                    e.preventDefault();
                });

                /* $('#summary-tab').on('click', function () {


                        $.ajax({
                            url: "{{url('product/OrderSummary')}}",
                           type: "POST",
                           data: {
                               order_id: <?= $orders[ 0 ]->order_id ?>,
                               invoice_id: <?= $orders[ 0 ]->invoice ?>,
                               us_id: <?= $orders[ 0 ]->user_id ?>,
                               tamount: <?= $orders[ 0 ]->total_amount ?>,
                               _token: '{{csrf_token()}}',
                           },
                           dataType: 'json',
                           success: function (res) {

                               // alert(JSON.stringify(res))
                               // console.log(res);
                               $('#show_balance_amount').html(res);


                           }
                       });
                   });*/


                $('#schedule-tab').on('click', function () {
                    {{--$.ajax({--}}
                    {{--    url: "{{url('api/GetSchedule')}}",--}}
                    {{--    type: "POST",--}}
                    {{--    data: {--}}
                    {{--        order_id: <?=$orders[ 0 ]->order_id?>,--}}
                    {{--        _token: '{{csrf_token()}}',--}}
                    {{--    },--}}
                    {{--    success: function (res) {--}}

                    {{--        // alert(JSON.stringify(res))--}}
                    {{--        // console.log(res);--}}
                    {{--        $('#schedule').html(res);--}}

                    {{--    }--}}
                    {{--});--}}
                });

                $('#transfer-tab').on('click', function () {


                    {{--$.ajax({--}}
                    {{--    url: "{{url('api/GetTransfer')}}",--}}
                    {{--    type: "POST",--}}
                    {{--    data: {--}}
                    {{--        order_id: <?=$orders[ 0 ]->order_id?>,--}}
                    {{--        _token: '{{csrf_token()}}',--}}
                    {{--    },--}}
                    {{--    success: function (res) {--}}

                    {{--        // alert(JSON.stringify(res))--}}
                    {{--        // console.log(res);--}}
                    {{--        let ink = 0;--}}
                    {{--        $('#transfer').html(res);--}}

                    {{--    }--}}
                    {{--});--}}
                });

                $('#refund-tab').on('click', function () {


                    $.ajax({
                        url: "{{url('product/RefundDD')}}",
                        type: "POST",
                        data: {
                            order_id: <?= $orders[ 0 ]->order_id ?>,
                            invoice_id: <?= $orders[ 0 ]->invoice ?>,
                            us_id: <?= $orders[ 0 ]->user_id ?>,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            // alert(JSON.stringify(res))
                            // console.log(res);
                            $('#transactions').html(res);

                        }
                    });
                });

                $('#add_refund').on('change', '#refundtype', function () {

                    var selected_option = $('#refundtype').val();

                    if (selected_option == "manual") {
                        $('#transactionidbox').html(' <label for="refundid" class="col-sm-2 col-form-label">Transaction ID</label><div class="col-sm-8"><input type="text" class="form-control" id="refundid" name="refundid" placeholder="Transaction ID" required></div>');
                    } else {

                        $('#transactionidbox').html('<input type="hidden" class="form-control" id="refundid" name="refundid" value="">');
                    }
                });

                $("#add_refund").on("submit", function (e) {
                    var dataString = $(this).serialize();


                    $.ajax({
                        url: "{{url('invoice/Refund')}}",
                        type: "POST",
                        data: {
                            data: dataString,
                            _token: '{{csrf_token()}}',
                        },
                        dataType: 'json',
                        success: function (res) {

                            $('<div style="color: green;">Refund Added successfully.</div>').insertBefore('#add_refund').delay(4000).fadeOut();
                            $('#transaction_details > tbody:first').append(res);
                            location.reload();
                        }
                    });
                    e.preventDefault();


                });


                // on modal hide
                $('#add-new-modal').on('hide.bs.modal', function () {

                    $(".new-item-trigger-clicked").removeClass('new-item-trigger-clicked');
                    $("#add-form-child").trigger("reset");
                });
                var required = 0;
                $('#add-submit').on('click', function (event) {

                    $('form#add-form-child').find('input').each(function () {
                        if (!$(this).prop('required')) {
                            //  console.log("not required");
                            required = 1;
                        } else {
                            console.log($(this).type);
                            alert('Please Select Required Fields');
                            required = 2;
                            return false;

                            event.preventDefault();

                        }
                    });

                    if (required == 1) {
                        // data_array = $("#add-form").serialize();
                        var data_array = $("#add-form-child input:checkbox:checked").map(function () {
                            return $(this).val();
                        }).get();
                        var model_option_specification_id = $('#model_option_specification_id').val();
                        var user_percentage = $('#user_percentage').val();
                        var user_retail_percentage = $('#userretailpercentage').val();
                        $.ajax({
                            url: "{{url('product/StoreChildProductquote')}}",
                            type: "POST",
                            data: {
                                order_id: <?= $orders[ 0 ]->order_id ?>,
                                user_id: <?= $orders[ 0 ]->user_id ?>,
                                child_product: data_array,
                                model_option_specification_id: model_option_specification_id,
                                user_percentage: user_percentage,
                                user_retail_percentage: user_retail_percentage,
                                _token: '{{csrf_token()}}',
                            },
                            success: function (res) {

                                $('#trailer_' + model_option_specification_id).text(res);
                                alert('Options Added');
                                location.reload();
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




                //For Schedule
                $('#editschedule').on('click', '#cancel', function (e) {
                    $(location).prop('href', '{{ '/admindashboard' }}');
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



                // on modal hide
                $('#lightbox4').on('hide.bs.modal', function () {
                    $('.image-item-trigger-clicked').removeClass('image-item-trigger-clicked')

                });


            });

            //$('#cancel').on('click', function () {
            $(document).on('click', "#cancel", function (e) {
                //location.reload();
                location.href = '/admindashboard';
            });

            $(document).on('click', "#add-item-new", function (e) {

                $(this).addClass('new-item-trigger-clicked');
                var dl = $(".new-item-trigger-clicked");
                var row = dl.closest(".data-row");
                var model_option_specification_id = dl.data('item-id');
                //console.log(model_option_specification_id);
                $.ajax({
                    url: "{{url('product/GetChildProductQuote')}}",
                    type: "POST",
                    data: {
                        order_id: <?= $orders[ 0 ]->order_id ?>,
                        user_id: <?= $orders[ 0 ]->user_id ?>,
                        boat_name: "<?= $orders[ 0 ]->mfg ?>",
                        model_option_specification_id: model_option_specification_id,
                        showdealer: 0,
                        _token: '{{csrf_token()}}',
                    },
                    success: function (res) {

                        // alert(JSON.stringify(res))
                        // console.log(res);
                        var options = {
                            'backdrop': 'static'
                        };
                        $('#child_product').html(res);
                        $('#add-new-modal').modal(options)

                    }
                });
                e.preventDefault();

            });


            function copyText() {
                var copyText = document.getElementById("bolnumber");
                copyText.select();
                copyText.setSelectionRange(0, 99999);
                navigator.clipboard.writeText(copyText.value);
            }

        </script>

    @endpush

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

@endsection
