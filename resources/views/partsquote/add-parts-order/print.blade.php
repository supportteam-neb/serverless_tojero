@extends('layouts.app')
@section('title', 'Print '.($orgsettings->part ?? 'Part').' Quote')
@section('content')
    <style type="text/css">

        #dealer_cost  {
            height: auto !important;
            width: auto !important;
            margin: 10px 0;
        }
        #dealer_cost:focus {
            box-shadow: none !important;
        }
        #onlydealer_cost  {
            height: auto !important;
            width: auto !important;
            margin: 10px 0;
        }
        #onlydealer_cost:focus {
            box-shadow: none !important;
        }
        /*.table-responsive table tr th:nth-child(2) {
            width: 100px !important;
            max-width: 100px !important;
            min-width: 100px !important;
        }
        .table-responsive table tr th:nth-child(3) {
            width: 100px !important;
            max-width: 100px !important;
            min-width: 100px !important;
        }
        .table-responsive table tr th:nth-child(4) {
            width: 180px !important;
            max-width: 180px !important;
            min-width: 180px !important;
        }*/
        .row.part-order-main .col-md-6 div {
            background: #efefef;
            font-size: 14px;
            padding: 5px 10px;
            border-bottom: 1px solid #fff;
            color: #1a4d80;
            font-weight: normal;
        }
    </style>

    <div class="container print">
        <div class="justify-content-center print-admin">
            <div class="card">
                <div class="card-header">
                    <span class="float-left">
                        <a target="_blank" class="btn btn-primary green-btn" id="pdfdownload"
                           href="{{ route('add-parts-quote.pdf', $order->order_id)  }}">Download PDF</a>
                    </span>
                    <span class="float-right">
{{--                        <a class="btn btn-primary" href="{{ route('admindashboard')  }}">Back</a>--}}
                    </span>
                    <span class="float-right">
                        @if (@$_GET['target'] == 'print')
                            <a class="btn green-btn btn-primary" href="{{ route('add-parts-quote.index')  }}">Back</a>
                        @elseif(@$_GET['target'] == 'part-admin-dashboard')
                            <a class="btn btn-primary green-btn" href="{{ url('add-parts-quote/'.$order->order_id.'/edit')  }}">Back</a>
                        @else
                            <a class="btn btn-primary green-btn" href="{{ route('add-parts-quote.index')  }}">Back</a>
                        @endif
                    </span>
                </div>
                <div class="card-body">

                    <p class="h3 text-center"><u>{{ $order->manufacturer_name . ' ' . $order->year.' '. $order->model}}</u></p>
                    <br/>
                    <div class="row">
                        <div class="col-sm-6">
                            <p class="h3">Order Summary</p>
                        </div>
                        @if(in_array('dealer-price',$allowedpermissions))
                            <div class="col-sm-6">
                                <strong>DC</strong> <input  style="display: inline" type="checkbox" class="form-control" value="" name="dealer_cost" id="dealer_cost">


                                <strong>Only DC</strong> <input  style="display: inline" type="checkbox" class="form-control" value="" name="onlydealer_cost" id="onlydealer_cost">
                                {{--                            <p class="h3">Dealer Cost | Retail Price</p>--}}
                            </div>
                        @endif

                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            @if(@$order->dc_order != "")
                            <p class="h5">DC ID: <b>{{ @$order->dc_order }}</b></p>
                            @endif
                                @if(@$order->mfg_order != "")
                            <p class="h5">Mfg's Order: <b>{{ @$order->mfg_order }}</b></p>
                                @endif
                                @if(@$order->unique_id != "")
                            <p class="h5">Unique ID: <b>{{ @$order->unique_id }}</b></p>
                                @endif
                                @if(@$order->oem_unique_id != "")
                            <p class="h5">OEM Unique ID: <b>{{ @$order->oem_unique_id }}</b></p>
                                @endif
                                @if(@$order->order_id != "")
                            <p class="h5">Order #: <b>PO{{ @$order->order_id }}</b></p>
                                @endif
                                @if(@$order->first_submitted != "")
                            <p class="h5">First Submitted: <b>{{ @$order->first_submitted }}</b></p>
                                @endif
                                @if(@$order->last_submitted != "")
                            <p class="h5">Last Submitted: <b>{{ @$order->last_submitted }}</b></p>
                                @endif
                                @if(@$totalretailparts != "")
                            <p class="h5">Total Retail {{ $orgsettings->part ?? 'Parts' }} : <b>${{ number_format((float)(@$totalretailparts ), 2, '.', '') }}</b></p>
                                @endif
                                @if(@$total_parts != "")
                            <p class="h5">Total {{ $orgsettings->part ?? 'Parts' }} : <b>${{ number_format((float)(@$total_parts ), 2, '.', '') }}</b></p>
                                @endif
                                @if(@$total_shipping_cost != "")
                            <p class="h5">Total Shipping : <b>${{ number_format((float)(@$total_shipping_cost ), 2, '.', '') }}</b></p>
                                @endif
                                @if(@$total_cost != "")
                            <p class="h5">Total Order : <b>${{ number_format((float)(@$total_cost ), 2, '.', '') }}</b></p>
                                @endif
                                @if(@$deposit != "")
                            <p class="h5">Total Deposit : <b>${{ number_format((float)(@$deposit ), 2, '.', '') }}</b></p>
                                @endif
                                @if(@$balance_amount != "")
                            <p class="h5">Balance : <b>${{ number_format((float)(@$balance_amount ), 2, '.', '') }}</b></p>
                                @endif



                            <br/>



                        </div>

                    </div>

                    <div class="row part-order-main">

                        <div class="col-md-6">
                            <h6>Billing Address</h6>
                            <div>Name:<strong>{{ $billing->shipping_name }}</strong></div>
                            <div>Address: <strong>{{ $billing->address }}</strong></div>
                            <div>City: <strong>{{ $billing->city }}</strong></div>
                            <div>State/Province/Region: <strong>{{ $billing->state }}</strong></div>
                            <div>Country: <strong>{{ $billing->country }}</strong></div>
                            <div>Zip/Postal Code: <strong>{{ $billing->zip }}</strong></div>
                            <div>Phone Number: <strong>{{ $billing->phone }}</strong></div>
                        </div>

                        <div class="col-md-6">
                            <h6>Shipping Address</h6>
                            @if($order->shipping == 0)
                                <div>Shipping Name: <strong>{{ $shipping->shipping_name }}</strong>
                                </div>
                                <div>Address: <strong>{{ $shipping->address }}</strong></div>
                                <div>City: <strong>{{ $shipping->city }}</strong></div>
                                <div>State: <strong>{{ $shipping->state }}</strong></div>
                                <div>Country: <strong>{{ $shipping->country }}</strong></div>
                                <div>Zip: <strong>{{ $shipping->zip }}</strong></div>
                                <div>Phone: <strong>{{ $shipping->phone }}</strong></div>
                                <div>Method: <strong>UPS</strong></div>
                            @else
                                <div>Shipping Name: <strong>{{ $shipping->shipping_name }}</strong>
                                </div>
                                <div>Address: <strong>{{ $shipping->address }}</strong></div>
                                <div>City: <strong>{{ $shipping->city }}</strong></div>
                                <div>State: <strong>{{ $shipping->state }}</strong></div>
                                <div>Country: <strong>{{ $shipping->country }}</strong></div>
                                <div>Zip: <strong>{{ $shipping->zip }}</strong></div>
                                <div>Phone: <strong>{{ $shipping->phone }}</strong></div>
                                <div>Method: <strong>{{ $shipping->carrier }}</strong></div>
                                {{--<div>Comment: <strong>{{ $shipping->comment }}</strong></div>--}}
                            @endif
                        </div>
                    </div>

                    <div class="row">

                        @if(count($part_option) > 0)
                        <div class="col-sm-12">
                            <div id="part_details" class="row">
                                <div class="table-responsive">
                                    <p class="h3">Invoice Items</p>
                                    <table class="table table-on-create">
                                        <thead class="thead-dark table-bordered">
                                        <tr>
                                            <th>#</th>
                                            <th></th>
                                            <th>Description</th>
                                            <th>Mfg {{ $orgsettings->part ?? 'Part' }} #</th>
                                            <th>Qty Req</th>
                                            <th>UOM</th>
                                            <th>Mfg Comment</th>
                                            <th id="dealer_column" style="display: none;">Dealer Price</th>
                                            <th id="oldretail_column">Retail Price</th>
<!--                                            <th>Dealer Price</th>
                                            <th>Retail Price</th>-->
                                            <th>Sub-Total</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php $i = 1 ?>
                                        <?php //dump($part_option);exit(); ?>
                                        @foreach($part_option as $key => $part)
                                            <?php $image = "";
                                            $imagename = $part->image;
                                            if ($imagename) {
                                                // $image = '<a title="' . $option->part_description . '" target="_blank"                                                href="/partfile/download/' . $option->part_option_id . '"><i class="fas fa-image"></i></a>';
                                                $image = '<a id="show-image" data-item-id="' . $part->part_option_id . '" title="' . $part->part_description . '" style="margin: 0 auto;display: inline;cursor: pointer" ><i class="fas fa-paperclip"></i></a>';
                                            } ?>
                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td class="image"><?= $image ?></td>
                                                <td>{{ $part->part_description }}</td>
                                                <td>{{ $part->mfg_part }}</td>
                                                <td>{{ $part->qty }}</td>
                                                <td>{{ $part->uom }}</td>
                                                <td>{{ $part->note }}</td>
                                                <td class="text-right" style="display: none" id="olddealer_column">
                                                    ${{ number_format((float)$part->price, 2, '.', '') }}
                                                </td>
                                                <td class="text-right" id="oldretail_column">
                                                    ${{ number_format((float)$part->retail_price, 2, '.', '') }}
                                                </td>
                                                <td class="text-right">
                                                    ${{ number_format((float)$part->sub_total, 2, '.', '') }}
                                                </td>
                                            </tr>
                                        @endforeach

                                        @foreach($customparts as $key => $part)


                                            <tr>
                                                <td>{{ $i++ }}</td>
                                                <td class="image"></td>
                                                <td>{{ $part->part_description }}</td>
                                                <td>{{ $part->mfg_part }}</td>
                                                <td>{{ $part->qty }}</td>
                                                <td>{{ $part->uom }}</td>
                                                <td>{{ $part->mfg_comment }}</td>
                                                <td class="text-right" style="display: none" id="olddealer_column">
                                                    ${{ number_format((float)$part->price, 2, '.', '') }}
                                                </td>
                                                <td class="text-right" id="oldretail_column">
                                                    ${{ number_format((float)$part->retail_price, 2, '.', '') }}
                                                </td>
                                                <td class="text-right">
                                                    ${{ number_format((float)$part->sub_total, 2, '.', '') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                        <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                            <td colspan="8" class="text-right" id="onlyretail">Total Amount</td>
                                            <td colspan="9" class="text-right" id="retaildealer" style="display: none">Total Amount</td>

                                            <td class="text-right font-weight-bold" >${{ number_format((float)$total_parts, 2, '.', '') }}</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                        @endif

                        @if(count($shipping_costs) > 0)
                        <div class="col-sm-12">


                            <p class="h3">Shipping Costs</p>

                            <table class="table table-on-create" id="shipping-table"
                                   style="margin-top: 30px;">
                                <thead class="thead-dark table-bordered">
                                <tr class="">

                                    <th>ID</th>
                                    <th>Created By</th>
                                    <th>Description</th>
                                    <th>Include in Total</th>
                                    <th>Cost</th>

                                </tr>
                                </thead>
                                <?php $count = 1;?>
                                @foreach($shipping_costs as $value => $option)
                                    {{--  {{ dump($data[$value]) }}--}}
                                    <tr class="data-row" id="tr_{{$count}}">
                                            <?php //dd($data); ?>

                                        <td class="c">{{ $count }}</td>
                                        <td style="display: none;"
                                            class="result_id">{{ $option->id}}</td>
                                        <td class="created_by">{{$option->name}}</td>
                                        <td class="shipping_desc">{{$option->description}}</td>
                                        <td id="include_in_total" class="include_in_total"><input
                                                type="checkbox" id="includeintotal"
                                                <?php if ($option->include_in_total == 1) echo "checked"; ?> disabled>
                                        </td>
                                        <td class="text-right" data-value="{{ $option->cost }}"
                                            id="cost_{{ $count }}">${{ number_format((float)(@$option->cost ), 2, '.', '') }}</td>



                                            <?php $count++; ?>
                                    </tr>
                                @endforeach
                                <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                    <td colspan="4" class="text-right">Total Amount</td>
                                    <td class="text-right font-weight-bold" >${{ number_format((float)$total_shipping_cost, 2, '.', '') }}</td>
                                </tr>
                            </table>
                        </div>
                        @endif
                        @if(count($transactions) > 0 || count($refundtransactions) > 0)
                        <div class="col-sm-12">
                            <p class="h3">Transactions</p>
                            <table class="table" width="100%" id="transaction_details">
                                <thead>
                                <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                    <th scope="col">Date</th>
                                    <th scope="col">Payment Method</th>
                                    <th scope="col">Transaction ID</th>
                                    <th scope="col">Amount</th>
<!--                                    <th scope="col">Transaction Fees</th>-->

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($transactions as $transaction)
                                    <tr id="trans{{$transaction->id}}">
                                        <td>{{$transaction->created_at}}</td>
                                        <td>@if($transaction->payment_method == "add")
                                                Credit Added
                                            @else
                                                {{$transaction->payment_method}}
                                            @endif</td>
                                        <td>{{$transaction->transaction_id}}</td>
                                        <td class="text-right">${{ number_format((float)(@$transaction->amount ), 2, '.', '') }}</td>
<!--                                        <td>{{$transaction->transaction_fees}}</td>-->

                                    </tr>
                                @endforeach

                                @foreach($refundtransactions as $transaction)
                                    <tr id="transrefund{{$transaction->id}}">
                                        <td>{{$transaction->created_at}}</td>
                                        <td>@if($transaction->refund_type == "remove")
                                                Credit Removed
                                            @else
                                                {{$transaction->refund_type}}
                                            @endif</td>
                                        <td>{{$transaction->refundtransaction_id}}</td>
                                        <td class="text-right">-${{ number_format((float)(@$transaction->amount ), 2, '.', '') }}</td>
<!--                                        <td>{{$transaction->transaction_fees}}</td>-->

                                    </tr>
                                @endforeach


                                </tbody>
                            </table>
                        </div>
                        @endif
                    </div>

                    <br>

                </div>
            </div>
        </div>
    </div>


    <!-- Attachment Modal -->
    <div class="modal fade" id="show-image-modal" tabindex="-1" role="dialog" aria-labelledby="show-image-modal-label"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="show-image-modal-label">Attachments</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="card text-white bg-dark mb-0">
                    <div class="card-body">


                        <div id="attachmentimages"></div>


                    </div>
                </div>


                <div class="modal-footer">
                    <a href="/partfile/download/" id="download_attachment">
                        <button type="button" class="btn btn-primary" id="image-submit">Download All</button>
                    </a>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script>
        $(document).ready(function () {


        $('#show-image-modal').on('hide.bs.modal', function () {
        $('.show-image-trigger-clicked').removeClass('show-image-trigger-clicked')
        //  $("#modelformoptions").trigger("reset");
        $('#attachmentimages').html('');
        })

        $(document).on('click', "#show-image", function (e) {

        $(this).addClass('show-image-trigger-clicked');
        var dl = $(".show-image-trigger-clicked");
        var row = dl.closest(".data-row");
        var parts_id = dl.data('item-id');
        //console.log(parts_id);
        $.ajax({
        url: "{{url('product/GetImageProduct')}}",
        type: "POST",
        data: {
        parts_id: parts_id,
        _token: '{{csrf_token()}}',
        },
        success: function (res) {

        //  alert(JSON.stringify(res))
        //return false;
        // console.log(res);
        var options = {
        'backdrop': 'static'
        };
        $("#download_attachment").attr("href", "/partfile/download/" + parts_id);
        $('#attachmentimages').html(res);
        $('#show-image-modal').modal(options)

        }
        });
        e.preventDefault();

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

                    $("#pdfdownload").attr("href", "/add-parts-quote/{{$order->order_id}}/pdf?showdealer=1");

                    $("#onlyretail").css({"display": "none"});
                    $("#retaildealer").css({"display": "table-cell"});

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
                    $("#pdfdownload").attr("href", "/add-parts-quote/{{$order->order_id}}/pdf?showdealer=0");

                    $("#onlyretail").css({"display": "table-cell"});
                    $("#retaildealer").css({"display": "none"});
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

                    $("#pdfdownload").attr("href", "/add-parts-quote/{{$order->order_id}}/pdf?showdealer=2");
                    $("#onlyretail").css({"display": "table-cell"});
                    $("#retaildealer").css({"display": "none"});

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

                    $("#pdfdownload").attr("href", "/add-parts-quote/{{$order->order_id}}/pdf?showdealer=0");

                    $("#onlyretail").css({"display": "table-cell"});
                    $("#retaildealer").css({"display": "none"});
                }

            })
        });

        </script>



@endsection

