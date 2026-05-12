@extends('layouts.app')
@section('title', 'View Part Order')
@section('content')

    <style type="text/css">

        .invoice_items tr {
            border-style: hidden;
        }

        .back_button {
            color: #fff;
            background-color: #4e73df;
            border-color: #4e73df;
            position: absolute;
            /*right: 4px;*/
            float: right;
            margin: 2px auto;

        }

        li.nav-item.back {
            /* display: block; */
            right: 70px;
            /* width: 300px; */
            position: absolute;
        }
        .row.part-order-main .col-md-6 div {
            background: #efefef;
            font-size: 14px;
            padding: 5px 10px;
            border-bottom: 1px solid #fff;
            color: #1a4d80;
            font-weight: normal;
        }
    </style>
    <div class="container print dark-blue">
        <div class="justify-content-center">
            <div class="card">
                {{-- <div class="card-header">
                     <span class="float-right">
                         <a class="btn btn-primary" href="{{ url('boat-orders')  }}">Back</a>
                     </span>
                 </div>--}}
                <div class="card-header">
                    {{--Edit Boat Orders
                    <span class="float-right">
                        <a class="btn btn-primary" href="{{ route('boat-orders.index') }}">Back</a>
                     </span>--}}
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                               aria-controls="home" aria-selected="true">Part Order
                                Details: PO{{ $manufacturer->order_id }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="invoice-tab" data-toggle="tab" href="#invoice" role="tab"
                               aria-controls="invoice" aria-selected="false">Invoice</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="notes-tab" data-toggle="tab" href="#notes" role="tab"
                               aria-controls="notes" aria-selected="false">Notes</a>
                        </li>


                        <!--                        <li class="nav-item">
                                                    <a class="nav-link" id="invoice-tab" data-toggle="tab" href="#invoice" role="tab"
                                                       aria-controls="invoice" aria-selected="false">Invoice</a>
                                                </li>-->
                        <li class="nav-item">
                            <a class="nav-link {{ !empty(old('tab')) && old('tab') == 'attachment-tab' ? 'active' : '' }}"
                               id="attachment-tab" data-toggle="tab" href="#attachment" role="tab"
                               aria-controls="attachment" aria-selected="false">Attachments</a>
                        </li>
                        <li class="nav-item back float-right1" style="margin-right: 10px;">
                            <a class="btn btn-primary back_button black-btn"
                               href="{{ route('add-parts-order.index') }}">Back</a>
                        </li>

                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            <p class="h3 text-center">
                                <u>{{ $manufacturer->manufacturer_name .' '. $manufacturer->year.'  '. $manufacturer->model }}</u>
                            </p>
                            <br/>
                            <div class="row">
                                <div class="col-sm-6">
                                    <p class="h3">Order Summary</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    @if(@$manufacturer->manufacturer_name != "")
                                        <p class="h5">Manufacturer: <b>{{ $manufacturer->manufacturer_name}}</b></p>
                                    @endif
                                    @if(@$manufacturer->mfg_order != "")
                                        <p class="h5">Mfg's Order #: <b>{{ $manufacturer->mfg_order }}</b></p>
                                    @endif
                                    @if(@$manufacturer->dc_order != "")
                                        <p class="h5">DC Order:<b>{{ $manufacturer->dc_order }}</b></p>
                                    @endif
                                    @if(@$manufacturer->order_id != "")
                                        <p class="h5">Order #: <b>PO{{ @$manufacturer->order_id }}</b></p>
                                    @endif
                                    @if(@$manufacturer->unique_id != "")
                                        <p class="h5">Product(Hull SN): <b>{{ $manufacturer->unique_id }}</b></p>
                                    @endif
                                    @if(@$manufacturer->model != "")
                                        <p class="h5">Product(Model): <b>{{$manufacturer->model}}</b></p>
                                    @endif
                                    @if(@$manufacturer->mfg_status != "")
                                        <p class="h5">Status: <b>{{$manufacturer->mfg_status}}</b></p>
                                    @endif
                                    @if(@$manufacturer->oem_unique_id != "")
                                        <p class="h5">OEM Unique ID: <b>{{$manufacturer->oem_unique_id}}</b></p>
                                    @endif
                                    @if(@$manufacturer->first_submitted != "")
                                        <p class="h5">First Submitted:
                                            <b>{{ date('Y/m/d h:i', strtotime($manufacturer->first_submitted)) }}</b></p>
                                    @endif
                                    @if(@$manufacturer->last_submitted != "")
                                        <p class="h5">Last Submitted:
                                            <b>{{ date('Y/m/d h:i', strtotime($manufacturer->last_submitted)) }}</b></p>
                                    @endif

                                    @if(@$totalretailparts != "")
                                        <p class="h5">Total Parts Retail : <b>${{ number_format((float)(@$totalretailparts ), 2, '.', '') }}</b></p>
                                    @endif
                                    @if(@$total_parts != "")
                                        <p class="h5">Total Parts : <b>${{ number_format((float)(@$total_parts ), 2, '.', '') }}</b></p>
                                    @endif
                                    @if(@$total_shipping_cost != "")
                                        <p class="h5">Total Shipping : <b>${{ number_format((float)(@$total_shipping_cost ), 2, '.', '') }}</b></p>
                                    @endif
                                    @if(@$total_parts != "")
                                        <p class="h5">Total Order : <b>${{ number_format((float)(@$total_parts + @$total_shipping_cost ), 2, '.', '') }}</b></p>
                                    @endif
                                    @if(@$deposit != "")
                                        <p class="h5">Total Deposit : <b>${{ number_format((float)(@$deposit ), 2, '.', '') }}</b></p>
                                    @endif
                                    @if(@$balance_amount != "")
                                        <p class="h5">Balance : <b>${{ number_format((float)(@$balance_amount ), 2, '.', '') }}</b></p>
                                    @endif

                                    {{--<p class="h5">Total fulfilled dealer price: <b>{{ $manufacturer->fulfilled }}</b></p>--}}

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
                                    @if($manufacturer->shipping == 0)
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

                            <br/>
                            @if(count($part_option) > 0)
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
                                                        <th>Mfg Part #</th>
                                                        <th>Qty Req</th>
                                                        <th>UOM</th>
                                                        <th>Mfg Comment</th>
                                                        <th>Dealer Price</th>
                                                        <th>Retail Price</th>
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
                                                            <td class="text-right">
                                                                ${{ number_format((float)$part->price, 2, '.', '') }}
                                                            </td>
                                                            <td class="text-right">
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
                                                            <td class="text-right">
                                                                ${{ number_format((float)$part->price, 2, '.', '') }}
                                                            </td>
                                                            <td class="text-right">
                                                                ${{ number_format((float)$part->retail_price, 2, '.', '') }}
                                                            </td>
                                                            <td class="text-right">
                                                                ${{ number_format((float)$part->sub_total, 2, '.', '') }}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                                        <td colspan="9" class="text-right">Total Amount</td>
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
                                                <!--                                                <th scope="col">Transaction Fees</th>-->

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
                                                    <!--                                                    <td>{{$transaction->transaction_fees}}</td>-->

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
                                                    <!--                                                    <td>{{$transaction->transaction_fees}}</td>-->

                                                </tr>
                                            @endforeach


                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            @endif

                        </div>


                        <div class="tab-pane" id="notes" role="tabpanel" aria-labelledby="notes-tab">


                            <div id="notes_details" class="col-md-12">
                                <div class="table-responsive">
                                    <div class="">
                                        <span><strong>Notes</strong></span>
                                        <button class="btn green-btn btn-main" href="#"
                                                id="add_new_notes" style="border: 1px solid #46a546 !important;float: right !important;">Add Note
                                        </button>
                                    </div>
                                    <br>
                                    <table class="table table-on-create" id="notes-table"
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

                                        @foreach($notes as $value => $option)
                                            {{--  {{ dump($data[$value]) }}--}}
                                            <tr class="data-row" id="tr_{{$count}}">
                                                    <?php //dd($data); ?>
                                                <td> <?php if ($manufacturer->mfg_status == 'Drafted' || $manufacturer->mfg_status == 'Info Required'){ ?>{{--<a id="edit-notes" href="javascript:;"
                                                       data-item-id="{{ $option->id}}"
                                                       title="Edit"><i class="fas fa-edit"></i></a>--}}
                                                    &nbsp;
                                                    <a title="Delete" href="javascript:;"
                                                       onclick="return  deleteNotesRow($(this))"
                                                       id="notes-delete">
                                                        <i class="fas fa-trash" style="color: #d52a1a"></i>
                                                    </a> <?php } ?></td>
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


                            <div class="modal fade" id="add_notes" tabindex="-1" role="dialog"
                                 aria-labelledby="add_notes-label"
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
                                                           for="modal-input-id">Note:</label>
                                                    <textarea class="form-control rounded-0"
                                                              name="note-description"
                                                              id="note-description" rows="10"></textarea>
                                                </div><!-- /desc -->

                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn green-btn" id="note-submit"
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

                        <div class="tab-pane fade" id="invoice" role="tabpanel" aria-labelledby="invoice-tab">
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="card">
                                        <div class="card-body">

                                            <table class="table" style="color: black;">
                                                <tbody>
                                                <tr>

                                                    <td>Client Name :</td>
                                                    <td style="background-color: #efefef;">
                                                        <span>{{$clientname}}</span></td>

                                                </tr>
                                                <tr>

                                                    <td>Invoice Date :</td>
                                                    <td style="background-color: #efefef;">

                                                        <input type='date' name="view_invoice_date"
                                                               id='view_invoice_date'
                                                               class="form-control"
                                                               value="<?php if (preg_match("/[1-9]/",
                                                                   @$invoice->created_at)) {
                                                                   echo date("Y-m-d", strtotime(@$invoice->created_at));
                                                               } ?>" disabled />
                                                    {{-- <span><?php echo date('d/m/Y');?></span></td>--}}

                                                </tr>
                                                <tr>

                                                    <td>Due Date :</td>
                                                    <td style="background-color: #efefef;">
                                                        <input type='date' name="view_invoice_due"
                                                               id='view_invoice_due'
                                                               class="form-control"
                                                               value="<?php if (preg_match("/[1-9]/",
                                                                   @$invoice->due_at)) {
                                                                   echo date("Y-m-d", strtotime(@$invoice->due_at));
                                                               } ?>" disabled />
                                                    {{-- <span><?php echo date('d/m/Y');?></span></td>--}}

                                                </tr>
                                                @if(@$invoice->invoice_reference != "")
                                                    <tr>
                                                        <td>Invoice Ref :</td>
                                                        <td><span>{{ @$invoice->invoice_reference }}</span>
                                                        </td>
                                                    </tr>
                                                @endif
                                                <?php if (@$invoice->exchange_rate <= 0){ ?>
                                                <tr>

                                                    <td>Total Parts Retail :</td>
                                                    <td style="background-color: #efefef;">
                                                        <span>${{ number_format((float)$totalretailparts, 2, '.', '')  }}</span>
                                                    </td>

                                                </tr>

                                                <tr>

                                                    <td>Total Parts :</td>
                                                    <td style="background-color: #efefef;">
                                                        <span>${{ number_format((float)$total_parts, 2, '.', '')  }}</span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>Total Shipping :</td>
                                                    <td style="background-color: #efefef;">
                                                        <span>${{ number_format((float)$total_shipping_cost, 2, '.', '')  }}</span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>Total Order :</td>
                                                    <td style="background-color: #efefef;">
                                                        <span>${{ number_format((float)($total_parts + $total_shipping_cost), 2, '.', '')  }}</span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>Total Deposit :</td>
                                                    <td style="background-color: #efefef;">
                                                        <span>${{ number_format((float)$deposit, 2, '.', '')  }}</span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>Balance :</td>
                                                    <td style="background-color: #efefef; color: #1a4d80;">
                                                        <span id="balance_amount"
                                                              style="color: #e02d1b; font-weight: 600;">
                                                            ${{ number_format((float)$balance_amount, 2, '.', '') }}
                                                        </span>
                                                    </td>

                                                </tr>

                                                <?php } ?>

                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                                <?php if (@$invoice->exchange_rate > 0){ ?>
                                <div class="col-sm-3">
                                    <div class="card">
                                        <div class="card-body">

                                            <table class="table" style="color: black;">
                                                <tbody>
                                                @if(@$preferences->selectexchange == "1")
                                                    <tr>
                                                        <td>Exchange Rate :</td>
                                                        <td style="border: 1px solid #e3e6f0 !important;background-color: #efefef"
                                                            class="text-right">
                                                            {{number_format((float)$invoice->exchange_rate,2,'.',',')}}
                                                        </td>
                                                    </tr>
                                                @endif
                                                <tr>

                                                    <td>AUD Total Parts :</td>
                                                    <td style="background-color: #efefef;text-align: right">
                                                                   <span id="usd_invoice">

                                                              <?php $aud_parts = (($total_parts) / $invoice->exchange_rate);
                                                                           if(@$preferences->showtax == 2)
                                                                           {
                                                                               $aud_parts = ($aud_parts*100)/(100+10);

                                                                           }else{

                                                                               $aud_parts = $aud_parts;
                                                                           }
                                                                           ?>
                                                                       ${{number_format((float)$aud_parts,2,'.',',')}}
                                                                   </span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>AUD Shipping :</td>
                                                    <td style="background-color: #efefef;text-align: right">
                                                                   <span id="usd_total">

                                                                     <?php $aud_shipping = (($total_shipping_cost) / $invoice->exchange_rate);
                                                                           if(@$preferences->showtax == 2)
                                                                           {
                                                                               $aud_shipping = ($aud_shipping*100)/(100+10);

                                                                           }else{

                                                                               $aud_shipping = $aud_shipping;
                                                                           }

                                                                           ?>
                                                                       ${{number_format((float)$aud_shipping,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                    </td>

                                                </tr>

                                                <tr>

                                                    <td>AUD GST :</td>
                                                    <td style="background-color: #efefef;text-align: right">
                                                                   <span id="aud_gst">
                                                                       <?php $aud_gst = ($aud_parts+$aud_shipping) * 0.1; ?>
                                                                       ${{number_format((float)$aud_gst,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                    </td>

                                                </tr>

                                                <tr>

                                                    <td>AUD Total :</td>
                                                    <td style="background-color: #efefef;text-align: right">
                                                                   <span id="aud_deposit"
                                                                         style="font-weight: 600;">

                                                                        <?php //$aud_gst = (($total_due+$audinvoiceitems)/$invoice->exchange_rate) * 0.1;
                                                                           $aud_final = $aud_parts+$aud_shipping + $aud_gst; ?>
                                                                      <b> ${{number_format((float)$aud_final,2,'.',',')}}</b>
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>AUD Deposit :</td>
                                                    <td id="aud_sub_total"
                                                        style="background-color: #efefef;text-align: right">
                                                        ${{number_format((float)$aud_diposit,2,'.',',')}}
                                                        {{--                                                            ${{$invoice->amount}}--}}
                                                    </td>

                                                </tr>
                                                <tr>

                                                    <td>AUD Balance :</td>
                                                    <td style="background-color: #efefef;text-align: right">
                                                                   <span id="aud_gst">
                                                                       <?php $aud_balance = ($aud_parts + $aud_shipping - $aud_diposit +$aud_gst); ?>
                                                                       ${{number_format((float)$aud_balance,2,'.',',')}}
                                                                       {{--                                                                ${{ $totalDue }}--}}
                                                                       {{--                                                                ${{$balance_amount}}--}}
                                                                   </span>
                                                    </td>

                                                </tr>


                                                </tbody>

                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>




                                <div class="col-sm-3" style="float: right">
                                    <div class="card">
                                        <div class="card-body">
                                            <p style="text-align: center;"><?php $statuspaid = $balance_amount == "0" ? "PAID" : "UNPAID" ?>
                                                                           <?php if ($statuspaid == "PAID"){ ?>
                                                <span
                                                    style="color: green;font-weight: bold;font-size: 18px;">{{$statuspaid}}</span>
                                                <?php } if ($statuspaid == "UNPAID"){ ?>
                                                <span
                                                    style="color: red;font-weight: bold;font-size: 18px;">{{$statuspaid}}</span>
                                                <?php } ?>
                                                <br/>
                                                Last Capture Attempt:
                                                <b><?php if($transactions) { $lasttransaction = end($transactions);

                                                       if ($lasttransaction != "") {
                                                           echo date('Y/m/d H:m:s',
                                                               strtotime($lasttransaction->created_at));
                                                       } ?></b>
                                                <br/>Last Payment Method: <b><?php if ($lasttransaction != "") {
                                                        echo $lasttransaction->payment_method;
                                                    } } ?></b>
                                            </p>

                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-3" style="">
                                    <!--                                        <a class="btn green-btn" id="invoicepdfshow"
                                           style="border: 1px solid #46a546 !important"
                                           href="{{ url('part-admin-dashboard/'.$manufacturer->order_id.'/invoicepdf') }}">DC  Invoice</a>-->
                                    <a class="btn green-btn" id="invoicepdfshow"
                                       style="border: 1px solid #46a546 !important"
                                       href="#">DC Invoice</a>
                                </div>
                            </div>
                            <div class="col-sm-6" style="float: right">
                                <div class="card">
                                    <div class="card-body">

                                    </div>
                                </div>
                            </div>


                            @if(count($transactions) > 0 || count($refundtransactions) > 0)
                                <h3>Transactions</h3>
                                <table class="table" width="100%" id="transaction_details">
                                    <thead>
                                    <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                        <th scope="col">Date</th>
                                        <th scope="col">Payment Method</th>
                                        <th scope="col">Transaction ID</th>
                                        <th scope="col" class="text-right">Amount</th>
                                        <th>Currency</th>
                                        {{--  <th>Bank Account</th>
                                          <th>Internal Invoice Reference</th>
                                          <th scope="col">Action</th>--}}
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($transactions as $transaction)
                                        <tr id="trans{{$transaction->id}}" class="data-row">
                                            <td class="date_added">{{ date("Y-m-d", strtotime($transaction->date_added)) }}</td>

                                            <td class="paymentmethod">@if($transaction->payment_method == "add")
                                                    Credit Added
                                                @else
                                                    {{$transaction->payment_method}}
                                                @endif</td>
                                            <td class="transactionid">{{$transaction->transaction_id}}</td>
                                            <td class="text-right">
                                                ${{ number_format((float)$transaction->amount, 2, '.', '') }}</td>
                                            <!--                                <td>{{$transaction->transaction_fees}}</td>-->
                                            <td>@if($transaction->payment_method == "add")
                                                    USD
                                                @else
                                                    {{strtoupper(@$transaction->currency)}}
                                                @endif</td>


                                        </tr>
                                    @endforeach

                                    @foreach($refundtransactions as $transaction)
                                        <tr id="transrefund{{$transaction->id}}">
                                            <td>{{ date("Y-m-d H:i:s", strtotime($transaction->updated_at)) }}</td>
                                            <td>@if($transaction->refund_type == "remove")
                                                    Credit Removed
                                                @else
                                                    {{$transaction->refund_type}}
                                                @endif</td>
                                            <td>{{$transaction->refundtransaction_id}}</td>
                                            <td class="text-right">
                                                -${{ number_format((float)$transaction->amount, 2, '.', '') }}</td>
                                            <!--                                <td>{{$transaction->transaction_fees}}</td>-->
                                            <td>@if($transaction->refund_type == "remove")
                                                    USD
                                                @else
                                                    {{strtoupper($transaction->currency)}}
                                                @endif</td>
                                            <td></td>
                                            <td></td>
                                            <td>
                                                <button class="btn btn-sm delete-invoice-item refund_transaction"
                                                        type="submit" value="Delete"
                                                        id="refunddelete_{{$transaction->id}}"><i class="fas fa-trash"
                                                                                                  style="color: #e74a3b"></i>
                                                </button>
                                            </td>

                                        </tr>
                                    @endforeach


                                    </tbody>
                                </table>
                            @endif
                            @if(count($part_option) > 0)
                                <h3>Invoice Items</h3>
                                    <?php //dd($partOption) ?>
                                <table class="table table-on-create">
                                    <thead class="thead-dark table-bordered">
                                    <tr>
                                        <th>#</th>
                                        <th></th>
                                        <th>Desc</th>
                                        <th>Mfg Part #</th>
                                        <th>Qty Req</th>
                                        <th>UOM</th>
                                        <th>Mfg Comment</th>
                                        <th class="text-right">Dealer Price</th>
                                        <th class="text-right">Retail Price</th>
                                        <th class="text-right">Sub-Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1 ?>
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
                                            <td class="text-right">
                                                ${{ number_format((float)$part->price, 2, '.', '') }}
                                            </td>
                                            <td class="text-right">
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
                                            <td class="text-right">
                                                ${{ number_format((float)$part->price, 2, '.', '') }}
                                            </td>
                                            <td class="text-right">
                                                ${{ number_format((float)$part->retail_price, 2, '.', '') }}
                                            </td>
                                            <td class="text-right">
                                                ${{ number_format((float)$part->sub_total, 2, '.', '') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                        <td colspan="9" class="text-right">Total Amount</td>
                                        <td class="text-right font-weight-bold">
                                            ${{ number_format((float)$total_parts, 2, '.', '') }}</td>
                                    </tr>
                                    </tbody>
                                </table>
                            @endif
                            @if(count($shipping_costs) > 0)
                                <h3>Shipping Cost</h3>
                                <table class="table table-on-create" id="shipping-table"
                                       style="margin-top: 30px;">
                                    <thead class="thead-dark table-bordered">
                                    <tr class="">
                                        <th></th>
                                        <th>ID</th>
                                        <th>Created By</th>
                                        <th>Description</th>
                                        <th>Include in Total</th>
                                        <th>Cost</th>

                                    </tr>
                                    </thead>
                                        <?php $count = 1; ?>
                                    @foreach($shipping_costs as $value => $option)
                                        {{--  {{ dump($data[$value]) }}--}}
                                        <tr class="data-row" id="tr_{{$count}}">
                                                <?php //dd($data); ?>
                                            <td></td>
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
                                                id="cost_{{ $count }}" class="text-right">${{ number_format((float)(@$option->cost ), 2, '.', '') }}</td>



                                                <?php $count++; ?>
                                        </tr>
                                    @endforeach
                                    <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                        <td colspan="5" class="text-right">Total Shipping Amount</td>
                                        <td class="text-right font-weight-bold"> ${{ number_format((float)$total_shipping_cost, 2, '.', '') }}</td>

                                    </tr>
                                </table>
                            @endif
                        </div>

                        <div  class="tab-pane fade  {{ !empty(old('tab')) && old('tab') == 'attachment-tab' ? 'show active' : '' }}"
                              id="attachment" role="tabpanel" aria-labelledby="attachment-tab">


                            <link
                                href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                                rel="stylesheet">

                            <script
                                src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>


                            <!--                            <form action="{{ route('partsdropzone.storeDropzone') }}" method="post"
                                  enctype="multipart/form-data" id="dropzone" class="dropzone">
                                @csrf
                            <div>
                                <h3>Upload Multiple Images and Videos By Click On Box</h3>
                            </div>
                            <input type="hidden" id="part_iddropzone" name="part_iddropzone"
                                   value="{{$manufacturer->order_id}}">
                            </form>-->
                            <br />
                            <div style="float: left;margin-right: 10px;">

                                <!-- Buttons to choose list or grid view -->
                                <a class="btnwar btnwar2 active" onclick="listView()" style="cursor: pointer;">
                                    <i class="fa fa-bars"></i> List
                                </a>
                                <a class="btnwar btnwar3" onclick="gridView()" style="cursor: pointer;"><i
                                        class="fa fa-th-large"></i> Grid
                                </a>
                            </div>
                            <div style="float: right;margin-right: 10px;">
                                <a href="/Partapi/downloadall/{{$manufacturer->order_id}}" id="downloadall_attachment">
                                    <button type="button" class="btn green-btn" id="image-submit">Download All</button>
                                </a>
                            </div>
                            <br />
                            <div id="attachment-list">
                            <table class="table table-on-create" id="attachment-table"
                                   style="margin-top: 30px;">
                                <thead class="thead-dark table-bordered">
                                <tr class="">
                                    <th></th>
                                    <th>ID</th>
                                    <th>Created By</th>
                                    <th>Date</th>
                                    <th>Name</th>
                                    <th>Description</th>

                                </tr>
                                </thead>

                                <?php $count = 1; if(@$attachments) {?>
                                @foreach(@$attachments as  $value => $option)

                                    <tr class="data-row" id="tr_{{$count}}">
                                            <?php //dd($data); ?>
                                        <td><!--<a title="Delete" href="javascript:;"
                                               onclick="return  deleteAttachmentRow($(this), {{ $option->id }}, {{ $count }})"
                                               id="attachment-delete">
                                                <i class="fas fa-trash" style="color: #d52a1a"></i>
                                            </a>--></td>
                                        <td class="c">{{ $count }}</td>
                                        <td style="display: none;" class="result_id">{{ $option->id}}</td>
                                        <td class="created_by">{{$option->name}}</td>
                                        <td class="created_from"><?php echo date('m/d/Y',
                                                strtotime($option->created_at)); ?></td>
                                        <td class="image_name"><a id="show-attachment-part" data-item-id="{{ $option->id }}" title="{{ $option->filename }}" style="margin: 0 auto;display: inline;cursor: pointer" >{{$option->filename}} </a></td>
                                        <td class="imagedesc_{{$option->id}}">{{$option->description }}</td>


                                            <?php $count++; ?>
                                    </tr>
                                @endforeach
                                <?php } ?>
                            </table>
                        </div>
                            <div id="attachment-grid">


                            </div>
                            <div class="modal fade" id="editwarranty_desc" tabindex="-1" role="dialog"
                                 aria-labelledby="editwarranty_desc-label"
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
                                        <div class="modal-body" id="editwarranty_desc-body-content">
                                            <div class="card text-white bg-dark mb-0">
                                                <!-- desc -->
                                                <div class="form-group">
                                                    <label class="col-form-label"
                                                           for="modal-input-id">Description:</label>
                                                    <textarea class="form-control rounded-0"
                                                              name="editwarranty_description"
                                                              id="editwarranty_description" rows="10"></textarea>
                                                </div><!-- /desc -->
                                                <input type="hidden" id="editwarrantydescmodal" name="editwarrantydescmodal">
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

                                            // Get images
                                            var myDropzone = this;
                                            $.ajax({
                                                url: '/Partapi/getAttachments/' + {{$manufacturer->order_id}},
                                                type: 'GET',
                                                dataType: 'json',
                                                success: function (data) {
                                                    //console.log(data);
                                                    $.each(data, function (key, value) {

                                                        /* var file = {name: value.name, size: value.size};
                                                         myDropzone.options.addedfile.call(myDropzone, file);
                                                         myDropzone.options.thumbnail.call(myDropzone, file, value.path);
                                                         myDropzone.emit("complete", file);*/
                                                    });
                                                }
                                            });
                                        },
                                        removedfile: function (file) {
                                            if (this.options.dictRemoveFile) {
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
                                                        url: '/partsapi/DeleteAttachments/' + {{$manufacturer->order_id}},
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
                                            }
                                        },

                                        success: function (file, response) {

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
                                                '<td>&nbsp;' +
                                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),'+response.lastinsert.id+','+table_counter+')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                                '<td class="c">' + table_counter + '</td>' +
                                                '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                                '<td class="created_by">' + finalDate + '</td>' +
                                                '<td class="created_from">' + response.lastinsert.name + '</td>' +
                                                '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-part" data-item-id="'+ response.lastinsert.id + '" title="'+  response.lastinsert.filename + '" style="margin: 0 auto;display: inline;cursor: pointer" >' + response.lastinsert.filename + '</a></td>' +
                                                '<td class="imagedesc_'+response.lastinsert.id+'">' + response.lastinsert.description + '</td>' +
                                                '</tr>';
                                                '</tr>';

                                            let partscount = $('#attachmentcount').text().replace('(', '');

                                            partscount = partscount.replace(')', '');


                                            if(partscount == ""){

                                                partscount = 0;
                                            }

                                            let partsc = parseInt(partscount) + parseInt(1);

                                            $('#attachmentcount').text('('+partsc+')');

                                            $('#attachment-table').append(html);
                                            gridView();
                                            file.previewElement.id = response.success;
                                            //console.log(file);

                                            $('.dz-preview').remove()
                                            // set new images names in dropzone’s preview box.
                                            var olddatadzname = file.previewElement.querySelector("[data-dz-name]");
                                            file.previewElement.querySelector("img").alt = response.success;
                                            olddatadzname.innerHTML = response.success;

                                            $('.dz-preview').remove()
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

                    </div>
                </div>

                <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
                <script src="//cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js" defer></script>
                <script>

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
                            url: '/part/grid-attachments-dealer',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'order_id': {{$manufacturer->order_id}},
                                'type': 'part',

                            },
                            success: function (result) {

                                $('#attachment-grid').html(result);
                            }
                        });


                    }
                    $(document).on('click', "#invoicepdfshow", function () {
                        /*var options = {
                            'backdrop': 'static'
                        };
                        $('#ShowInvoiceSelect').modal(options)*/

                        $.ajax({
                            url: "{{url('invoice/Getdcpreferences')}}",
                            type: "POST",
                            data: {

                                order_id: {{$manufacturer->order_id}},
                                type: "part",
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

                                    window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=1&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                                } else if (data == "BSB" && currency.length == 2) {

                                    window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=2&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                } else if (data == "SWIFT" && (currency[0] == "USD")) {

                                    window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=3&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                } else if (data == "BSB" && (currency[0] == "AUD")) {

                                    window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=4&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');
                                } else if (data == "SWIFT" && (currency[0] == "AUD")) {

                                    window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=5&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                } else if (data == "BSB" && (currency[0] == "USD")) {

                                    window.open('/part-admin-dashboard/{{$manufacturer->order_id}}/invoicepdf?show=6&exchange=' + showexchange + '&currency=' + showcurrency, '_blank');

                                }
                            },
                            error: function (jqXHR, exception) {

                            },
                        });
                    });
                    $(document).ready(function () {


                        $('#attachment-tab').on('click', function () {

                            gridView();

                        });

                        $(document).on('click', "#edit_attachmentlist", function () {

                            var options = {
                                'backdrop': 'static'
                            };
                            var attachment_id = $(this).data("id");
                            $('#editwarrantydescmodal').val(attachment_id);
                            $('#editwarranty_description').val($('.imagedesc_'+attachment_id).text());


                            $('#editwarranty_desc').modal(options);

                        });

                        $(document).on('click', "#edit_attachment", function () {

                            var options = {
                                'backdrop': 'static'
                            };
                            var attachment_id = $(this).data("id");
                            $('#editwarrantydescmodal').val(attachment_id);
                            $('#editwarranty_description').val($('#imagedesc_'+attachment_id).text());


                            $('#editwarranty_desc').modal(options);

                        });

                        $('#description-submit').on('click', function () {

                            var attachment_desc = $("#editwarranty_description").val();
                            var attachment_id = $("#editwarrantydescmodal").val();

                            if (attachment_desc == "") {
                                alert('Please enter description');
                                return false;
                            }

                            $.ajax({
                                url: '/part/edit-part-description',
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    'order_id': {{$manufacturer->order_id}},
                                    'attachment_desc': attachment_desc,
                                    'attachment_id':attachment_id,
                                    'type': 'warranty',

                                },
                                success: function (result) {

                                    alert('Description Updated');
                                    $('#imagedesc_'+attachment_id).text(result);
                                    $('.imagedesc_'+attachment_id).text(result);




                                }
                            });

                        });
                        $(document).on('click','#show-attachment-part',function(){


                            //console.log($(this).data('itemId'));
                            var part_attachment_id = $(this).data('itemId');
                            $.ajax({
                                url: "{{url('Partapi/GetAttachments')}}",
                                type: "POST",
                                data: {
                                    part_attachment_id: part_attachment_id,
                                    _token: '{{csrf_token()}}',
                                },
                                success: function (res) {

                                    window.open(res, '_blank');
                                }
                            });
                        });
                        $(document).on('click', "#add_new_notes", function () {

                            $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                            var options = {
                                'backdrop': 'static'
                            };
                            $('#add_notes').modal(options);
                        });

                        $('#add_notes').on('hide.bs.modal', function () {
                            $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                            $("#edit-form").trigger("reset");
                        })

                        $('#note-submit').on('click', function () {

                            var note_desc = $("#note-description").val();

                            if (note_desc == "") {
                                alert('Please enter description');
                                return false;
                            }

                            $.ajax({
                                url: '/partnotes/add-new-note',
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    'note_desc': note_desc,
                                    'part_id': {{$manufacturer->order_id}},
                                    'user_id': {{$manufacturer->user_id}},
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
                                    // dteSplit = datespl.split("-");
                                    yr = dteSplit[0]; //special yr format, take last 2 digits
                                    month = dteSplit[1];
                                    day = dteSplit[2];

                                    finalDate = month + "/" + day + "/" + yr;

                                    let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                        '<td><!-- <a id="edit-notes" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> --> &nbsp;' +
                                        '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteNotesRow($(this))" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                        '<td class="c">' + table_counter + '</td>' +
                                        '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                                        '<td class="created_date">' + finalDate + '</td>' +
                                        '<td class="created_by">' + result.name + '</td>' +
                                        '<td id="notes_desc" class="notes_desc" data-value="' + result + '">' + result.notes + '</td>' +
                                        '</tr>';

                                    $('#notes-table').append(html);
                                    $("#note-description").val('');

                                    let partscount = $('#notescount').text().replace('(', '');

                                    partscount = partscount.replace(')', '');

                                    let partsc = parseInt(partscount) + parseInt(1);

                                    $('#notescount').text('(' + partsc + ')');

                                    $.ajax({
                                        url: '/partnotes/note-mail',
                                        type: 'POST',
                                        dataType: 'json',
                                        headers: {
                                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                        },
                                        data: {
                                            'note_id': result.id,
                                            'part_id': {{$manufacturer->order_id}},
                                            'user_id': {{$manufacturer->user_id}},
                                        },
                                        success: function (result) {


                                        }
                                    });
                                }
                            });

                        });

                    });
                </script>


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
                    });

                </script>


@endsection
