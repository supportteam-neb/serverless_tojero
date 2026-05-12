<?php //dump($ordersh); ?>
@foreach($ordersh as $order)
    {!! Form::model($order, ['route' => ['admindashboard.updateschedule', $order->order_id], 'method'=>'POST','id'=>'editschedule'],array('class' => 'form-inline')) !!}
    <div class='row'>
        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Req Freight</strong></label>
                {!! Form::text('freight', null, array('placeholder' => 'Freight','class' => 'form-control', 'id' => 'freight')) !!}
            </div>
        </div>
        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Req Freight Service</strong></label>
{{--                <div class="input-group">--}}
{{--                    {!! Form::text('freight_service', null, array('placeholder' => 'Freight Service','class' => 'form-control', 'id' => 'freight_service')) !!}--}}
{{--                    <div class="input-group-append">--}}
{{--                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown"--}}
{{--                                aria-expanded="false" style="padding: .275rem .75rem !important;">Track--}}
{{--                        </button>--}}
{{--                        <div class="dropdown-menu">--}}
{{--                            <a class="dropdown-item" href="https://www.maersk.com/tracking/" target="_blank">Maersk</a>--}}
{{--                            <a class="dropdown-item" href="https://www.walleniuswilhelmsen.com/track-trace"--}}
{{--                               target="_blank">Wallenius Wilhelmsen</a>--}}
{{--                            <a class="dropdown-item"--}}
{{--                               href="https://www.oocl.com/eng/ourservices/eservices/cargotracking/Pages/cargotracking.aspx"--}}
{{--                               target="_blank">OOOCL</a>--}}
{{--                            <a class="dropdown-item" href="https://www.msc.com/en/track-a-shipment"--}}
{{--                               target="_blank">MSC</a>--}}
{{--                            <a class="dropdown-item" href="https://www.hoeghautoliners.com/my-cargo" target="_blank">Hoegh--}}
{{--                                Autoliners</a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

                <div class="input-group">
                    <select name="freight_service" class="form-control" id="freight_service">
                        <option value="">Select</option>
                        <option value="https://www.maersk.com/tracking/" {{ ($ordersh[ 0 ]->freight_service == 'https://www.maersk.com/tracking/' ? 'selected' : '') }}>
                            Maersk
                        </option>
                        <option value="https://www.walleniuswilhelmsen.com/track-trace"
                                {{  $ordersh[ 0 ]->freight_service == 'https://www.walleniuswilhelmsen.com/track-trace' ? 'selected' : '' }} >
                            Wallenius Wilhelmsen
                        </option>
                        <option
                            value="https://www.oocl.com/eng/ourservices/eservices/cargotracking/Pages/cargotracking.aspx"
                            {{ $ordersh[ 0 ]->freight_service == 'https://www.oocl.com/eng/ourservices/eservices/cargotracking/Pages/cargotracking.aspx' ? 'selected' : '' }} >
                            OOOCL
                        </option>
                        <option value="https://www.msc.com/en/track-a-shipment"
                                {{ $ordersh[ 0 ]->freight_service == 'https://www.msc.com/en/track-a-shipment' ? 'selected' : ''  }}>
                            MSC
                        </option>
                        <option value="https://www.hoeghautoliners.com/my-cargo"
                                {{ $ordersh[ 0 ]->freight_service == 'https://www.hoeghautoliners.com/my-cargo' ? 'selected' : ''  }}>
                            Hoegh Autoliners
                        </option>
                        <option value="https://www.gocomet.com/online-container-tracking"
                            {{ $ordersh[ 0 ]['freight_service'] == 'https://www.gocomet.com/online-container-tracking' ? 'selected' : ''  }}>
                            GoComet
                        </option>
                    </select>
                    <span class="input-group-addon" id="clear_addon">
                        <a href="#" class="btn btn-outline-secondary" target="_blank" id="track"
                           style="padding: .275rem .75rem !important;">Track</a>
                    </span>
                </div>
            </div>
        </div>
        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Req Ship
                    </strong></label>
                <div class='input-group date' id="req_ship">
                    <div id="datepicker"></div>
                    <input type='date' name="req_ship" id='req_ship' class="form-control"
                           value="<?php if (preg_match("/[1-9]/", $order->req_ship)) {
                               echo date("Y-m-d", strtotime($order->req_ship));
                           } ?>"/>
                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                          id='req_ship'></span></span>
                </div>

            </div>

        </div>

        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Port Of Loading</strong></label>
                {!! Form::text('loading_port', null, array('placeholder' => 'Port of Loading','class' => 'form-control', 'id' => 'loading_port')) !!}

            </div>
        </div>

    </div>
    <div class='row'>

        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Port of Discharge</strong></label>
                {!! Form::text('discharge_port', null, array('placeholder' => 'Port of Discharge','class' => 'form-control', 'id' => 'discharge_port')) !!}
            </div>
        </div>
        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Pre Prod Conf
                    </strong></label>
                <div class='input-group date' id="planned_pre_prod">
                    <input type='date' name="planned_pre_prod" id='planned_pre_prod'
                           class="form-control"
                           value="<?php if (preg_match("/[1-9]/", $order->planned_pre_prod)) {
                               echo date("Y-m-d", strtotime($order->planned_pre_prod));
                           }?>"/>
                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                          id='planned_pre_prod'></span></span>
                </div>
            </div>

        </div>

        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Est Build Date</strong></label>

                <div class='input-group' id="est_ship">
                    <input type='date' name="est_ship" id='est_ship' class="form-control"
                           value="<?php if (preg_match("/[1-9]/", $order->est_ship)) {
                               echo date("Y-m-d", strtotime($order->est_ship));
                           }?>"/>
                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                          id='est_ship'></span></span>
                </div>

            </div>
        </div>

        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Est Completion Date</strong></label>
                <div class='input-group' id="est_completion_date">
                    <input type='date' name="est_completion_date" id='est_completion_date' class="form-control"
                           value="<?php if (preg_match("/[1-9]/", $order->est_completion_date)) {
                               echo date("Y-m-d", strtotime($order->est_completion_date));
                           }?>"/>
                    <span class="input-group-addon">
                        <span class="glyphicon glyphicon-calendar" id='est_completion_date'></span></span>
                </div>
            </div>
        </div>

    </div>

    <div class='row'>

        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Vessel</strong></label>
                {!! Form::text('vessel', null, array('placeholder' => 'Vessel','class' => 'form-control', 'id' => 'vessel')) !!}
            </div>
        </div>
        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Boat Cut-Off Date
                    </strong></label>

                <div class='input-group' id="cutoff">
                    <input type='date' name="cutoff" id='cutoff' class="form-control"
                           value="<?php if (preg_match("/[1-9]/", $order->cutoff_date)) {
                               echo date("Y-m-d", strtotime($order->cutoff_date));
                           } ?>"/>
                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                          id='est_ship'></span></span>
                </div>
            </div>

        </div>

        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Date of Shipment</strong></label>
                <div class='input-group' id="date_shipment">
                    <input type='date' name="date_shipment" id='date_shipment' class="form-control"
                           value="<?php if (preg_match("/[1-9]/", $order->shipment_date)) {
                               echo date("Y-m-d", strtotime($order->shipment_date));
                           } ?>"/>
                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                          id='est_ship'></span></span>
                </div>
            </div>
        </div>
        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Date of Arrival</strong></label>
                <div class='input-group' id="date_arrival">
                    <input type='date' name="date_arrival" id='date_arrival' class="form-control"
                           value="<?php if (preg_match("/[1-9]/", $order->arrival_date)) {
                               echo date("Y-m-d", strtotime($order->arrival_date));
                           } ?>"/>
                    <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                          id='est_ship'></span></span>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class='col-sm-3'>
            <div class="form-group">
                <label for="name"><strong>Booking/BOL Number
                    </strong></label>
                <div class="input-group">
                    {!! Form::text('bolnumber', null, array('placeholder' => 'Booking/BOL Number','class' => 'form-control', 'id' => 'bolnumber')) !!}
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-secondary" onclick="copyText()"
                                aria-expanded="false" style="padding: .275rem .75rem !important;" name="copy-text">
                            Copy
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <input type="hidden" name="user_id" id="user_id" value="{{$order->user_id}}"/>
    <input type="hidden" name="order_id" id="order_id" value="{{$order->order_id}}"/>
    </div>


    <div style="text-align: center;margin: 20px;">

        <button type="submit" class="btn btn-primary" id="update-form update-form-for-admin">Update</button>

        <button type="button" class="btn btn-secondary" id="cancel">Cancel</button>

    </div>
    </form>
@endforeach
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function () {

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
            } else  {
                $('#track').css('pointer-events', 'all');
                $('#track').css('cursor', 'pointer');
                $('#track').attr('href', req_freight_service);
            }
        });
    });
    function copyText() {
        var copyText = document.getElementById("bolnumber");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value);
    }
</script>
