@extends($extend)
@section('title', 'Edit Profile')
@section($showcontent)

    <div class="container edit-main">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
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

            <style type="text/css">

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

                /* Float four columns side by side */
                .column {
                    float: left;
                    width: 25%;
                    padding: 10px 10px;
                }

                /* Remove extra left and right margins, due to padding */
                .row {
                    margin: 0 -5px;
                }

                /* Clear floats after the columns */
                .row:after {
                    content: "";
                    display: table;
                    clear: both;
                }

                /* Responsive columns */
                @media screen and (max-width: 600px) {
                    .column {
                        width: 100%;
                        display: block;
                        margin-bottom: 20px;
                    }
                }

                /* Style the counter cards */
                .card {
                    box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
                    padding: 16px;

                    background-color: white;
                }

                i:hover {
                    cursor: pointer;
                }

                #purchaseplantable input {
                    width: 100%;
                }

                @media only screen and (max-width: 450px) {
                    #purchaseplantable input {
                        width: 100px;
                    }
                }
            </style>
            <div class="card">
                <i class="fas fa-circle-notch fa-spin show-spinner"
                   style="font-size:60px;position: absolute;left: 50%;top: 50%;z-index: 9999;color: #000000;display: none"></i>
                {{-- <div class="card-header">Edit a user
                     <span class="float-right">
                     <a class="btn btn-primary" href="{{ route('users.index') }}">Users</a>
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
                                   aria-controls="home" aria-selected="true">Edit Profile</a>
                            </li>

                            <?php
                        if (($roles == 'dealer' or $roles == 'Dealer') && ($user->parent_company == 0)){
                            ?>
                        @if($dbname != "")

                                <li class="nav-item">
                                    <a class="nav-link" id="schedule-tab" data-toggle="tab" href="#schedule" role="tab"
                                       aria-controls="schedule" aria-selected="false">Shipping Address</a>
                                </li>

                            @can('credits')
                                <li class="nav-item">
                                    <a class="nav-link" id="credits-tab" data-toggle="tab" href="#credits" role="tab"
                                       aria-controls="credits" aria-selected="false">Credits</a>
                                </li>
                            @endcan
                        @endif

                            <li class="nav-item">
                                <a class="nav-link" id="preferences-tab" data-toggle="tab" href="#preferences"
                                   role="tab"
                                   aria-controls="preferences" aria-selected="false">Email Preferences</a>
                            </li>


                            <li class="nav-item">
                                <a class="nav-link" id="purchaseplan-tab" data-toggle="tab" href="#purchaseplan"
                                   role="tab"
                                   aria-controls="purchaseplan" aria-selected="false">Purchase Plan</a>
                            </li>




                            <?php } elseif (($roles == 'dealer' or $roles == 'Dealer') && ($user->parent_company > 0)){ ?>

                            @if($dbname != "")
                                @can('shipping')
                                    <li class="nav-item">
                                        <a class="nav-link" id="schedule-tab" data-toggle="tab" href="#schedule" role="tab"
                                           aria-controls="schedule" aria-selected="false">Shipping Address</a>
                                    </li>
                                @endcan
                                @can('credits')
                                    <li class="nav-item">
                                        <a class="nav-link" id="credits-tab" data-toggle="tab" href="#credits" role="tab"
                                           aria-controls="credits" aria-selected="false">Credits</a>
                                    </li>
                                @endcan
                            @endif
                            @can('preferences')
                                <li class="nav-item">
                                    <a class="nav-link" id="preferences-tab" data-toggle="tab" href="#preferences"
                                       role="tab"
                                       aria-controls="preferences" aria-selected="false">Email Preferences</a>
                                </li>
                            @endcan
                            @can('purchaseplan')
                                <li class="nav-item">
                                    <a class="nav-link" id="purchaseplan-tab" data-toggle="tab" href="#purchaseplan"
                                       role="tab"
                                       aria-controls="purchaseplan" aria-selected="false">Purchase Plan</a>
                                </li>

                            @endcan
                            <?php } ?>

                        @if(@$prospectivedealer)

                                <li class="nav-item">

                                    <a class="nav-link" id="prospective-tab" data-toggle="tab" href="#prospective"
                                       role="tab"
                                       aria-controls="prospective" aria-selected="false">Dealership Form</a>
                                </li>

                        @endif

                        <li class="nav-item back float-right1">
                            <a class="btn btn-primary black-btn back_button" href="{{ route('home') }}">Back</a>
                        </li>

                    </ul>
                </div>

                <div class="card-body">

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                            {!! Form::model($user, ['route' => ['users.update-profile', $user->id], 'method'=>'POST','class' => 'update-profile-form']) !!}
                            {{-- <div class="form-group">
                                 <label for="name"><strong>Alias</strong></label>
                                 {!! Form::text('name', null, array('placeholder' => 'Alias','class' => 'form-control', 'id' => 'name', 'required'=>'required')) !!}
                             </div>--}}
                            @if($roles == 'dealer' or $roles == 'Dealer')
                                @if($dbname != "")
                                    <div class="form-group">
                                        <label for="name"><strong>Business Name</strong></label>
                                        {!! Form::text('business_name', null, array('placeholder' => 'Business Name','class' => 'form-control', 'id' => 'business_name', 'disabled'=>'disabled')) !!}
                                    </div>
                                @endif
                            @endif
                            <div class="form-group">
                                <label for="name"><strong>First Name</strong></label>
                                {!! Form::text('first_name', null, array('placeholder' => 'First Name','class' => 'form-control', 'id' => 'first_name', 'required'=>'required')) !!}
                            </div>


                            <div class="form-group">
                                <label for="name"><strong>Last Name</strong></label>
                                {!! Form::text('last_name', null, array('placeholder' => 'Last Name','class' => 'form-control', 'id' => 'last_name', 'required'=>'required')) !!}
                            </div>

                            <input type="hidden" value="{{ $user->id }}" name="user_id">
                            <div class="form-group">
                                <label for="email"><strong>Email</strong></label>
                                {!! Form::text('email', null, array('placeholder' => 'Email','class' => 'form-control', 'id'=>'email', 'readonly',)) !!}
                            </div>
                            <div class="form-group">
                                <label for="password"><strong>Password</strong></label>
                                <div class="form-label-group input-group">
                                    <input placeholder="Password" class="form-control password" id="t1"
                                           name="password" type="password"
                                           pattern="^(?=.*?[A-Z])(?=(.*[a-z]){1,})(?=(.*[\d]){1,})(?=(.*[\W]){1,})(?!.*\s).{8,}$">
                                    <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i id="eye" class="far fa-eye-slash" onclick=""></i>
                                            </span>
                                    </div>
                                    <ul id="d1" class="list-group" style="margin-top: 35px">
                                        <li class="list-group-item list-group-item-success">Password Conditions</li>
                                        <li class="list-group-item" id=d12>
                                            <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1
                                            uppercase
                                            character (min)
                                        </li>
                                        <li class="list-group-item" id=d13>
                                            <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1
                                            lowercase
                                            character (min)
                                        </li>
                                        <li class="list-group-item" id=d14>
                                            <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1
                                            special
                                            character (min)
                                        </li>
                                        <li class="list-group-item" id=d15>
                                            <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1
                                            numeric
                                            character (min)
                                        </li>
                                        <li class="list-group-item" id=d16>
                                            <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 8
                                            Characters
                                            (min)
                                        </li>
                                        <li class="list-group-item" id=d17>
                                            <span class='glyphicon glyphicon-remove' aria-hidden='true'></span> Spaces
                                            are not
                                            allowed
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="timezone">TimeZone</label>
                                <select name="timezone" class="form-control">
                                    @foreach(timezone_identifiers_list() as $tz)
                                        <option value="{{ $tz }}"
                                            {{ auth()->user()->timezone == $tz ? 'selected' : '' }}>
                                            {{ $tz }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                        @if($user->parent_company == 0)
                                @if($roles == 'dealer' or $roles == 'Dealer')
                                    @if($dbname != "")
                                        <div class="form-group">
                                            <label for="address">Address[1]</label>
                                            <input type="text" class="form-control" id="address"
                                                   placeholder="Area, Building"
                                                   name="address" value="{{ $user['address'] }}" required>
                                        </div>
                                        <div class="form-group" col-md-6>
                                            <label for="city">City</label>
                                            {{--                            <select id="city" class="form-control" name="city" required>--}}
                                            {{--                                @foreach ($city as $data)--}}
                                            {{--                                    <option value="{{$data->id}}" {{ ($user['city'] == $data->id) ?'selected':'' }}>--}}
                                            {{--                                        {{$data->name}}--}}
                                            {{--                                    </option>--}}
                                            {{--                                @endforeach--}}
                                            {{--                            </select>--}}
                                            <input type="text" name="city" id="city" class="form-control"
                                                   value="{{ $user['city'] }}" required>
                                        </div>
                                    @endif
                                @endif

                                <div class="form-group mb-3" col-md-6>
                                    <label for="state">State</label>
                                    {{--                            <select id="state" class="form-control" name="state" required>--}}
                                    {{--                                @foreach ($states as $data)--}}
                                    {{--                                    <option value="{{$data->id}}" {{ ($user['state'] == $data->id) ?'selected':'' }}>--}}
                                    {{--                                        {{$data->name}}--}}
                                    {{--                                    </option>--}}
                                    {{--                                @endforeach--}}
                                    {{--                            </select>--}}
                                    <input type="text" name="state" id="state" class="form-control"
                                           value="{{ $user['state'] }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="country">Country</label>
                                    <select id="country" class="form-control" name="country" required>
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $data)
                                            <option
                                                value="{{$data->id}}" {{ ($user['country'] == $data->id) ?'selected':'' }}>
                                                {{$data->name}}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                @if($dbname != "")
                                    @if($roles == 'dealer' or $roles == 'Dealer')
                                        <div class="form-group">
                                            <label for="inputZip">Zip</label>
                                            <input type="text" class="form-control" id="inputZip" name="zip"
                                                   value="{{ $user['zip'] }}"
                                                   placeholder="Zip" required>
                                        </div>
                                    @endif
                                @endif
                                <div class="form-group">
                                    <label for="phone">Phone</label>
                                    <input type="text" class="form-control" id="phone" placeholder="Phone" name="phone"
                                           value="{{ $user['phone'] }}" required>
                                </div>

                            @endif
                            <button type="submit" class="btn green-btn">Submit</button>
                            {!! Form::close() !!}
                        </div>


                        <div class="tab-pane fade" id="schedule" role="tabpanel" aria-labelledby="schedule-tab">
                            <div class="row" id="addresscolumns">
                                <div class="column">
                                    <div class="card" style="text-align: center;height: 300px;">
                                        <a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0"
                                           style="margin: 0 auto;display: block;width: 35px;" title="Add New"><i
                                                class="fa fa-fw fa-plus"></i></a><br>
                                        <p style="font-size: 24px;">Add New Address</p>
                                    </div>
                                </div>


                                    <?php foreach ($shipping_address as $row) { ?>
                                <div class="column" id="ship_{{$row->id}}">
                                    <div class="card">
                                        <div class="data-row" id="<?php echo $row->id; ?>">
                                            <input type="hidden" name="de" id="de" value="<?php echo $row->id; ?>">

                                            <b>Shipping Alias Name : </b><span
                                                id="shippingname"><?php echo $row->shipping_name; ?></span><br>
                                            <b>Business Name : </b><span
                                                id="businessname"><?php echo $row->business_name; ?></span><br>
                                            <b>First Name : </b><span
                                                id="firstname"><?php echo $row->first_name; ?></span><br>
                                            <b>Last Name : </b><span
                                                id="lastname"><?php echo $row->last_name; ?></span><br>
                                            <b>Address : </b><span id="address"><?php echo $row->address; ?></span><br>
                                            <b>Phone number: </b> <span id="phone"><?php echo $row->phone; ?></span><br>
                                            <b>Zip : </b><span id="zip"><?php echo $row->zip; ?></span><br>
                                            <b>City : </b><span id="city"><?php echo $row->city; ?></span><br>
                                            {{--                                        <b>City : </b><?php foreach ($city as $data) {--}}
                                            {{--                                            if ($row->city == $data->id) {--}}
                                            {{--                                                echo '<span id="cityn">'.$data->name.'</span><br>';--}}

                                            {{--                                            }--}}
                                            {{--                                        }--}}
                                            {{--                                        --}}
                                            {{--                                        ?> --}}
                                            <b>State : </b><span id="state"><?php echo $row->state; ?></span><br>
                                            {{--                                        <span id="city" style="display: none;"><?php echo $row->city; ?></b></span>--}}
                                            {{--                                        <b>State : </b><?php foreach ($states as $data) {--}}
                                            {{--                                            if ($row->state == $data->id) {--}}
                                            {{--                                                echo '<span id="staten">'.$data->name.'</span><br>';--}}

                                            {{--                                            }--}}
                                            {{--                                        }--}}
                                            {{--                                        ?> <span id="state"--}}
                                            {{--                                                 style="display: none;"><?php echo $row->state; ?></b></span>--}}
                                            <b>Country : </b><?php foreach ($countries as $data) {
                                                if ($row->country == $data->id) {
                                                    echo '<span id="countryn">' . $data->name . '</span><br>';
                                                }
                                            }
                                                                 ?>
                                            <span id="country"
                                                  style="display: none;"><?php echo $row->country; ?></b></span>
                                            <b>Method : </b><span id="method"><?php echo $row->method; ?></b></span><br>
                                            <b>Comments : </b><span
                                                id="comments"><?php echo $row->comment; ?></b></span><br><br>
                                            <p>
                                                <a href="#" id="edit-ship">Edit</a>
                                                <i class="fas fa-ellipsis-v"></i>
                                                <a href="" id="delete-item"
                                                   data-del-id="<?php echo $row->id; ?>">Delete</a>
                                                <i class="fas fa-ellipsis-v"></i>
                                                    <?php if ($row->default == '0') { ?>
                                                <a href="#"
                                                   style="color:#337ab7;background: none !important;border: none;"
                                                   name="default" id="default">Make as default</a>
                                                <?php } ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>

                        </div>
                        @can('credits')
                            <div class="tab-pane fade" id="credits" role="tabpanel" aria-labelledby="credits-tab">


                                <div id="credit_details" class="col-md-12">

                                    @php
                                        // --- Credits part ---
                                        $usdCredits = collect($credits)->filter(fn($c) => strtoupper($c->currency) === 'USD');
                                        $audCredits = collect($credits)->filter(fn($c) => strtoupper($c->currency) === 'AUD');

                                        $usdCreditCount = $usdCredits->count();
                                        $audCreditCount = $audCredits->count();

                                        $usdCreditAmount = $usdCredits->sum(fn($c) => $c->type === 'remove' ? -$c->amount : $c->amount);
                                        $audCreditAmount = $audCredits->sum(fn($c) => $c->type === 'remove' ? -$c->amount : $c->amount);

                                        $displayusd = $usdCreditCount > 0 ? 'block' : 'none';
                                        $displayaud = $audCreditCount > 0 ? 'block' : 'none';

                                        // --- Transactions part ---
                                        $allTransactions = collect($transactions)->merge($refundtransactions);

                                        $usdTransactions = $allTransactions->filter(fn($t) => strtoupper($t->currency) === 'USD');
                                        $audTransactions = $allTransactions->filter(fn($t) => strtoupper($t->currency) === 'AUD');

                                        $usdTransCount = $usdTransactions->count();
                                        $audTransCount = $audTransactions->count();

                                        $usdTransAmount = $usdTransactions->sum(fn($t) => ($t->payment_method ?? $t->refund_type) === 'add' ? $t->amount : -$t->amount);
                                        $audTransAmount = $audTransactions->sum(fn($t) => ($t->payment_method ?? $t->refund_type) === 'add' ? $t->amount : -$t->amount);

                                        // Build heading text dynamically
                                        $currencyParts = [];
                                   if ($usdTransCount > 0) $currencyParts[] = "\$" . number_format($usdTransAmount, 2) . "";
                                   if ($audTransCount > 0) $currencyParts[] = "\$" . number_format($audTransAmount, 2) . "";
                                   $currencyText = implode(', ', $currencyParts);

                                        $totalTransactions = $allTransactions->count();
                                    @endphp
                                    <h3>
                                        Credits
                                        @if($usdCreditCount > 0)
                                            <span style="font-size: 14px; color: #555;">
                ({{ $usdCreditCount }} items) — ${{ number_format($usdCreditAmount, 2)}}

            </span>
                                        @endif @if($audCreditCount > 0)
                                            <span style="font-size: 14px; color: #555;">
               ({{ $audCreditCount }} items) — ${{ number_format($audCreditAmount, 2)}}
            </span>
                                        @endif
                                    </h3>
                                    <div class="table-responsive">

                                        <br>
                                        <table class="table table-on-create" id="credit-table"
                                               style="margin-top: 30px;">
                                            <thead class="thead-dark table-bordered">
                                            <tr class="">


                                                <th width="10%">Date</th>
                                                <th width="20%">Description</th>
                                                <th width="20%">Source</th>
                                                <th width="20%">Amount</th>


                                            </tr>
                                            </thead>
                                                <?php $count = 1; ?>

                                            @foreach($credits as $value => $option)
                                                {{--  {{ dump($data[$value]) }}--}}
                                                <tr class="data-row" id="tr_{{$count}}">
                                                        <?php //dd($data); ?>


                                                    <td style="display: none;"
                                                        class="result_id">{{ $option->id}}</td>
                                                    <td class="created_date"><?php echo date('Y-m-d',
                                                            strtotime($option->date_added)); ?></td>
                                                    <td class="c_desc">{{$option->description}}</td>
                                                    <td class="c_source">{{ucfirst($option->source)}}</td>
                                                    @if($option->type == "remove")
                                                        <td class="c_amt text-right">
                                                            -${{ number_format((float)$option->amount, 2, '.', '') }}</td>
                                                    @else
                                                        <td class="c_amt text-right">
                                                            ${{ number_format((float)$option->amount, 2, '.', '') }}</td>
                                                    @endif



                                                        <?php $count++; ?>
                                                </tr>
                                            @endforeach

                                        </table>


                                        @if(count($transactions) > 0 || count($refundtransactions) > 0)
                                            @if($totalTransactions > 0)
                                                <h3>
                                                    Transactions
                                                    @if(!empty($currencyText))
                                                        <span style="font-size: 14px; color: #555;">
                ({{ $totalTransactions }} items) — {{ $currencyText }}
            </span>
                                                    @endif
                                                </h3>
                                            @endif
                                            <table class="table" width="100%" id="transaction_details">
                                                <thead>
                                                <tr style="background-color: #1a4d80 !important;color: aliceblue;border-radius: 10px;">
                                                    <th scope="col">Date</th>
                                                    <th scope="col">Description</th>
                                                    <th scope="col">Payment Method</th>
                                                    <th scope="col">Transaction ID</th>
                                                    <th scope="col" class="text-right">Amount</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($transactions as $transaction)
                                                    <tr id="trans{{$transaction->id}}">
                                                        <td>{{ date("Y-m-d H:i:s", strtotime($transaction->updated_at)) }}</td>
                                                        <td>
                                                            <a href="/add-parts-order/{{$transaction->invoice_id}}">PO{{$transaction->invoice_id}}</a>
                                                        </td>
                                                        <td>@if($transaction->payment_method == "add")
                                                                Credit Added
                                                            @else
                                                                {{$transaction->payment_method}}
                                                            @endif</td>
                                                        <td>{{$transaction->transaction_id}}</td>
                                                        <td class="text-right">
                                                            ${{ number_format((float)$transaction->amount, 2, '.', '') }}</td>
                                                    </tr>
                                                @endforeach

                                                @foreach($refundtransactions as $transaction)
                                                    <tr id="transrefund{{$transaction->id}}">
                                                        <td>{{ date("Y-m-d H:i:s", strtotime($transaction->updated_at)) }}</td>
                                                        <td>
                                                            <a href="/add-parts-order/{{$transaction->invoice_id}}">PO{{$transaction->order_id}}</a>
                                                        </td>
                                                        <td>@if($transaction->refund_type == "remove")
                                                                Credit Removed
                                                            @else
                                                                {{$transaction->refund_type}}
                                                            @endif</td>
                                                        <td>{{$transaction->refundtransaction_id}}</td>
                                                        <td class="text-right">
                                                            -${{ number_format((float)$transaction->amount, 2, '.', '') }}</td>
                                                    </tr>
                                                @endforeach


                                                </tbody>
                                            </table>
                                        @endif
                                    </div>
                                </div>

                            </div>
                        @endcan

                            <?php
                        if ($roles == 'dealer' or $roles == 'Dealer') {
                            ?>
                        <div class="tab-pane fade" id="preferences" role="tabpanel" aria-labelledby="preferences-tab">
                            <div id="alert_box" class="alert alert-success alert-dismissible fade show" role="alert"
                                 style="display: none"></div>

                            {{--                        <div class="form-check">--}}
                            {{--                            <input name="received" class="form-check-input" type="checkbox" value="1" id="checkbox"--}}
                            {{--                                {{ $user->receive_email_notification == 1 ? 'checked' : '' }}>--}}
                            {{--                            <label class="form-check-label" for="checkbox">--}}
                            {{--                                Receive Email Notifications.--}}
                            {{--                            </label>--}}
                            {{--                        </div>--}}

                            {{--<p>Please use comma (,) after each email address</p>--}}
                            <p>Press Enter after each Email</p>
                                <?php
                                $boats = [];
                                foreach ($emailPreferencesBoats as $value) {
                                    $boats[] = $value->email;
                                }
                                $parts = [];
                                foreach ($emailPreferencesParts as $value) {
                                    $parts[] = $value->email;
                                }
                                $warranty = [];
                                foreach ($emailPreferencesWarranty as $value) {
                                    $warranty[] = $value->email;
                                }

                                $marketplace = [];
                                foreach ($emailPreferencesMarketplace as $value) {
                                    $marketplace[] = $value->email;
                                }
                                ?>
                            <strong>Boat Order</strong>
                            <select class="form-control" multiple="multiple" id="boat" name="boat_order">
                                @foreach($boats as $value)
                                    <option selected>{{ $value }}</option>
                                @endforeach
                            </select>
                            <br><br>
                            <strong>Part Order</strong>
                            <select class="form-control" multiple="multiple" id="part" name="part_order">
                                @foreach($parts as $value)
                                    <option selected>{{ $value }}</option>
                                @endforeach
                            </select>
                            <br><br>
                            <strong>Warranty</strong>
                            <select class="form-control" multiple="multiple" id="warranty" name="warranty">
                                @foreach($warranty  as $value)
                                    <option selected>{{ $value }}</option>
                                @endforeach
                            </select>
                            <br><br>
                            <strong>Marketplace</strong>
                            <select class="form-control" multiple="multiple" id="marketplace" name="marketplace">
                                @foreach($marketplace  as $value)
                                    <option selected>{{ $value }}</option>
                                @endforeach
                            </select>
                            <br><br>
                            <button type="button" class="btn green-btn" id="preference_click">Submit</button>
                        </div>

                        <div class="tab-pane fade" id="purchaseplan" role="tabpanel" aria-labelledby="purchaseplan-tab">

                            {!! Form::model($user, ['route' => ['users.update-purchaseplan', $user->id], 'method'=>'POST']) !!}
                            <div class="form-group">
                                <label for="brand">Select Brand</label>
                                <select id="brandboats" class="form-control" name="brandboats">

                                    <option value="">Select Brand</option>
                                        <?php if (count($userboats) > 0){ ?>
                                    @foreach ($userboats as $key => $boats)
                                        <option value="{{@$boats->id}}">
                                            {{@$boats->name}}
                                        </option>
                                    @endforeach
                                    <?php } else {
                                    } ?>


                                </select>
                            </div>


                            <div class="form-group" id="finyear" style="display: none;">
                                <label for="brand">Select Financial Year</label>
                                <select id="financialyear" class="form-control" name="financialyear">
                                    <option value="">Select Financial Year</option>
                                    {{-- <option value="2023">2023-24</option>--}}
                                    @foreach ($years as $yr)
                                        <option value="{{ $yr }}">{{ $yr }}-{{ $yr + 1 }}</option>
                                    @endforeach

                                </select>
                            </div>
                            <br/> <input type="hidden" value="{{ $user->id }}" name="user_id">
                            <input type="hidden" value="usersubmit" name="submitfrom">
                            <div id="purchaseplantable"></div>

                            <br/>
                            <!--                        <button type="submit" class="btn green-btn">Submit</button>-->
                            {!! Form::close() !!}

                        </div>


                            <?php
                        }
                            ?>


                        <div class="tab-pane fade" id="prospective" role="tabpanel" aria-labelledby="prospective-tab">


                            <div class="row">
                                <div class="col-md-12">
                                    <table class="table" style="width: 100%" border="1">

                                        <thead class="thead-dark table-bordered">
                                        <tr>
                                            <th>Action</th>
                                            <th>Company Name</th>
                                            <th>Primary Contact Person Name</th>
                                            <th>ABN/ACN</th>
                                            <th>Status</th>
                                            <th>Date Modified</th>


                                        </tr>
                                            <?php foreach ($dealershipforms as $dealershipform) { ?>
                                        <tr class="data-row row1 odd ui-sortable-handle">
                                            <td>
                                                    <?php if ($dealershipform->status == "Drafted" || $dealershipform->status == "Info Required") { ?>
                                                <a title="Edit Order" target="_blank"
                                                   href="/prospectivedealer/{{$dealershipform->id}}/edit">
                                                    <i style="text-align: center;" class="fas fa-edit"
                                                       type="submit" value="Edit" id=""></i>
                                                </a>
                                                <?php } ?>
                                            </td>


                                            <td>{{$dealershipform->company_name}}</td>
                                            <td>{{$dealershipform->primary_contact_person_name}}</td>
                                            <td>
                                                    <?php $acnabn = json_decode(@$dealershipform->company_acn_abn);
                                                    $acn = isset($acnabn[ 1 ]) ? $acnabn[ 1 ] : "";

                                                    ?>
                                                {{$acn}}</td>
                                            <td>{{$dealershipform->status}}</td>
                                            <td>{{$dealershipform->updated_at}}</td>


                                        </tr>
                                        <?php } ?>
                                        </thead>
                                    </table>

                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>


            @push('style')
                <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
                <style type="text/css">
                    #bailment_table input {
                        width: 100% !important;
                    }

                    .required:after {
                        content: " *";
                        color: red;
                    }

                    .card-header {
                        margin-bottom: 0;
                        border-bottom: 1px solid transparent;
                        color: #ffffff;
                        line-height: 0;
                        text-transform: capitalize !important;
                        font-weight: 600;
                        letter-spacing: 1px;
                        font-size: 18px !important;
                        padding: 00;
                        background: transparent;
                    }

                    #performance_table th, #performance_table td {
                        /* border: none !important;*/
                        padding: 5px;
                    }

                    #performance_table {
                        border: none;
                    }

                    #add-bailment {
                        background: #46a546;
                        border-color: #46a546;
                    }

                    #add-item {
                        background: #46a546;
                    }

                    #prospective_dealer p {
                        color: #fff !important;
                        padding: 0 !important;
                        margin: .25rem .40rem !important;
                        font-size: 14px;
                        text-align: center !important;
                    }

                    #prospective_dealer input {
                        overflow: visible;
                        width: 100%;
                        border: 1px solid #d1d3e2 !important;
                        border-radius: .35rem;
                    }

                    #prospective_dealer td {
                        padding: 5px;
                    }

                    #physical_table input {
                        margin: 0 10px !important;
                    }

                    #prospective_dealer #physical_table input {
                        width: auto;
                    }

                    #prospective_dealer abbr {
                        color: #000;
                        text-align: center;
                        padding: 15px;
                        display: block;
                    }

                    #marine_dealership_position {
                        width: auto !important;
                    }

                    #marine_dealership {
                        width: auto !important;
                    }

                    #physical_table td {
                        padding: 5px 10px;
                    }

                    #physical_table th {
                        padding: 10px;
                    }

                    .add {
                        background: #46a546;
                        color: #fff;
                        font-size: 16px;
                        padding: 5px 10px;
                        border-radius: 5px;
                        border: none !important;
                    }

                    #staffing_table input {
                        width: 100%;
                    }

                    #location_table input {
                        width: 100%;
                    }

                    #location_table td, #location_table th {
                        border: transparent;
                        padding: 5px;
                    }

                    #add-item {
                        text-align: center;
                    }

                    #add-bailment {
                        text-align: center;
                        margin: 10px auto !important;
                    }

                    .table-1 {
                        width: 100% !important;
                    }

                    .col-md-12.header-bar {
                        text-align: justify;
                        background-color: #1a4d80 !important;
                        color: white;
                    }

                    .pbexperience {
                        width: 100%;
                    }

                    #uppercontent {
                        width: auto !important;
                    }

                    #lowercontent {
                        width: auto !important;
                    }

                    #bailment_table {
                        margin-bottom: 20px;
                    }

                    #bailment_table th {
                        padding: 5px;
                    }

                    #uppercontentmodal-body-contents li p {
                        text-indent: 0 !important;
                        padding: 0 5px !important;
                    }

                    #uppercontentmodal p span {
                        padding: 0 5px;
                    }

                    /*table td {
                        padding: 5px !important;
                    }*/
                    #add-form input[type="checkbox"], input[type="radio"] {
                        width: 20px;
                    }

                    .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
                        color: #000;
                        background-color: transparent;
                        border-color: #dddfeb #dddfeb #fff;
                    }

                    @media only screen and (max-width: 450px) {
                        #prospective_dealer table {
                            overflow-x: auto !important;
                            display: block !important;
                        }

                        #prospective_dealer th {
                            padding: 5px 10px;
                        }

                        #prospective_dealer td {
                            padding: 5px 10px;
                        }

                        #physical_table td {
                            display: block;
                            font-size: 14px;
                        }
                    }

                    .back_button {
                        color: #fff;
                        background-color: #4e73df;
                        border-color: #4e73df;
                        position: absolute;
                        right: 4px;
                        float: right;
                        margin: 2px auto;
                    }

                    #dealershipform p {
                        color: #fff !important;
                        padding: 0 !important;
                        margin: .25rem .40rem !important;
                        font-size: 14px;
                        text-align: center !important;
                    }

                    #dealershipform abbr {
                        color: #000;
                        text-align: center;
                        padding: 15px;
                        display: block;
                    }

                    #dealershipform label {
                        margin-bottom: 0;
                    }

                    #dealershipform .form-control:disabled, .form-control[readonly] {
                        background-color: transparent;
                        opacity: 1;
                    }

                    #physical_table td {
                        color: #858796;
                        font-weight: normal !important;
                    }

                    #data_table td, th {
                        border: none !important;
                    }

                    #performance_table td, th {
                        border: none !important;
                    }

                    .allborder {

                        border: solid 1px #BDBFCE;
                    }

                    #location_table {
                        padding-top: 30px !important;
                        display: block;
                    }

                    #physical_table th {
                        color: #1a4d80;
                    }

                    #physical_table td {
                        color: #858796;
                    }

                    #location_table th {
                        color: #1a4d80;
                    }

                    #staffing_table th {
                        color: #1a4d80;
                    }

                    #staffing_table td {
                        color: #858796 !important;
                    }

                    .row.allborder.gary-color abbr {
                        color: #858796 !important;
                    }

                    .agreement {
                        color: black;
                        font-weight: bold;
                    }

                    #prospective_dealer .form-control:disabled, .form-control[readonly] {
                        background-color: transparent;
                        opacity: 1;
                    }

                    #location_table td, #location_table th {
                        border: transparent;
                        padding: 5px 20px;
                    }

                </style>
            @endpush
            @push('scripts')

                <script src="{{ \Illuminate\Support\Facades\URL::asset('js/user.js') }}"></script>
                <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
                <script src="{{ \Illuminate\Support\Facades\URL::asset('js/prospective.js') }}"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>


                <script>

                    document.addEventListener("DOMContentLoaded", function () {
                        const userTz = Intl.DateTimeFormat().resolvedOptions().timeZone;
                        const select = document.querySelector('select[name="timezone"]');

                        // Only auto-select if user does NOT already have a timezone selected
                        if (select && !select.value) {
                            for (let option of select.options) {
                                if (option.value === userTz) {
                                    option.selected = true;
                                    break;
                                }
                            }
                        }
                    });


                    document.addEventListener("DOMContentLoaded", function () {
                        function attachDobListener(dobId, ageId) {
                            const dobInput = document.getElementById(dobId);
                            const ageInput = document.getElementById(ageId);

                            if (dobInput && ageInput) {
                                dobInput.addEventListener("change", function () {
                                    if (this.value) {
                                        const today = new Date();
                                        const dob = new Date(this.value);
                                        let age = today.getFullYear() - dob.getFullYear();
                                        const monthDiff = today.getMonth() - dob.getMonth();
                                        const dayDiff = today.getDate() - dob.getDate();

                                        if (monthDiff < 0 || (monthDiff === 0 && dayDiff < 0)) {
                                            age--;
                                        }

                                        ageInput.value = age >= 0 ? age : "";
                                    } else {
                                        ageInput.value = "";
                                    }
                                });
                            }
                        }

                        // Attach for Add modal
                        attachDobListener("newbailment_dob", "newbailment_age");

                        // Attach for Edit modal
                        attachDobListener("newbailment_dob_edit", "newbailment_age_edit");
                    });
                </script>

                <script>
                    $('#country').select2();
                    $('#modal_country').select2({
                        placeholder: "Selected Country",
                        width: "resolve",
                        templateResult: function (data) {
                            return data.text;
                        },
                    });
                    $('#modal_country_new').select2({
                        placeholder: "Select Country",
                        width: "resolve",
                        templateResult: function (data) {
                            return data.text;
                        },
                    });
                    $('select[name="timezone"]').select2({
                        placeholder: "Select a timezone",
                        allowClear: true,
                        width: '100%'
                    });
                    function stopRefresh() {
                        //<form id="preference_form" action="" type="post" onsubmit="return stopRefresh(event)">
                        return false;
                    }

                    $(document).on('change', "input[name^='received']", function () {
                        $.ajax({
                            url: "{{url('/product/users/editprofile/receive-email-notifications')}}",
                            type: 'POST',
                            data: {
                                id: {{ $user->id }},
                                _token: '{{csrf_token()}}'
                            },
                            success: function (result) {
                                if (result == 1) {
                                    $('#alert_box').show().text('Email Preferences is Activated').delay(2000).fadeOut();
                                } else {
                                    $('#alert_box').show().text('Email Preferences is Deactivated').delay(2000).fadeOut();
                                }
                            }
                        });
                    });

                    $(document).on('keyup mouseup', "#monthly input", function (e) {

                        e.preventDefault();
                        var classname = $(this).attr('class');
                        var idname = $(this).attr('id');

                        var fields = classname.split('_');
                        var sum = 0;
                        var rowsum = 0;
                        $("." + classname).each(function () {

                            if (!isNaN(this.value) && this.value.length != 0) {
                                sum += parseFloat(this.value);
                            }

                        });

                        $("#" + fields[0] + "_total").val(sum.toFixed(0));

                        //  $("#"+idname).each(function () {
                        $('#monthly input[id^="' + idname + '"]').each(function () {
                            console.log(idname);
                            if (!isNaN(this.value) && this.value.length != 0) {
                                rowsum += parseFloat(this.value);
                            }

                        });

                        $("#" + idname + "_total").val(rowsum.toFixed(0));

                        var monthlytotal = 0;

                        $(".rowall").each(function () {

                            if (!isNaN(this.value) && this.value.length != 0) {
                                monthlytotal += parseFloat(this.value);
                            }

                        });

                        $("#rowall_total").val(monthlytotal.toFixed(0));

                        var quarter1 = parseInt($("#row2_total").val()) + parseInt($("#row3_total").val()) + parseInt($("#row4_total").val());
                        var quarter2 = parseInt($("#row5_total").val()) + parseInt($("#row6_total").val()) + parseInt($("#row7_total").val());
                        var quarter3 = parseInt($("#row8_total").val()) + parseInt($("#row9_total").val()) + parseInt($("#row10_total").val());
                        var quarter4 = parseInt($("#row11_total").val()) + parseInt($("#row12_total").val()) + parseInt($("#row13_total").val());

                        $("#firstquarter").val(quarter1);
                        $("#secondquarter").val(quarter2);
                        $("#thirdquarter").val(quarter3);
                        $("#fourthquarter").val(quarter4);
                        var allquarter = quarter1 + quarter2 + quarter3 + quarter4;
                        $("#allquarter").val(allquarter);


                    });


                    const userId = {{ $user->id }};
                    const yearId = {{ $year_id }};


                    $('#purchasePlanModal').on('shown.bs.modal', function () {
                        let activatedTab = false;
                        let completedRequests = 0;

                        boatModules.forEach(module => {
                            $.ajax({
                                url: "{{ route('users.purchaseplan') }}",
                                method: "POST",
                                data: {
                                    user_id: userId,
                                    boat_id: module.id,
                                    year_id: yearId,
                                    _token: "{{ csrf_token() }}",
                                    form_name: encodeURIComponent(formName)
                                },
                                success: function (response) {
                                    $('#purchaseplantable-' + module.id).html(response.html);
                                    $('#smalltext_' + module.id).html(response.small_text);

                                    if (!response.isQualified && !activatedTab) {
                                        const tabId = '#module-tab-' + response.boat_id;
                                        const tabTrigger = $('a[href="' + tabId + '"]');

                                        if (tabTrigger.length > 0) {
                                            tabTrigger.tab('show');
                                            activatedTab = true;
                                        }
                                    }

                                    if (response.isQualified) {
                                        const tabId = '#module-tab-' + response.boat_id;
                                        const tabTrigger = $('a[href="' + tabId + '"]');
                                        tabTrigger.addClass('disabled');
                                        $('#edit-' + response.boat_id).css('display', 'inline');
                                    }
                                },
                                error: function (xhr) {
                                    $('#purchaseplantable-' + module.id).html('<div class="text-danger">Failed to load data.</div>');
                                    console.error(xhr.responseText);
                                },
                                complete: function () {
                                    completedRequests++;

                                    // When all AJAX calls are done, then bind the blocker
                                    if (completedRequests === boatModules.length) {
                                        bindTabSwitchBlocker();
                                    }
                                }
                            });
                        });
                    });


                    function bindTabSwitchBlocker() {
                        $('a[data-toggle="tab"]').off('show.bs.tab').on('show.bs.tab', function (e) {
                            const fromTabId = $(e.relatedTarget).attr('href'); // e.g. #module-tab-123

                            if (!fromTabId) return;

                            const assigned = $(`${fromTabId} input[name="assigned_value_product"]`).val();
                            const allQuarter = $(`${fromTabId} #allquarter`).val();

                            if (parseInt(allQuarter) < parseInt(assigned)) {
                                e.preventDefault(); // ❌ block tab switch
                                alert(`Tab switch blocked.\nReason: Assigned product value (${assigned}) and sum of all quarters (${allQuarter}) do not match.`);
                            }
                        });
                    }

                    // Activate tab on edit icon click
                    $(document).on('click', '.editboatmodal', function () {
                        const boatId = $(this).attr('id').replace('edit-', '');
                        const tabLink = $('#tab-' + boatId);
                        const tabPane = $('#module-tab-' + boatId);
                        // Get the currently active tab pane
                        const currentTabPane = $('#purchasePlanModal .tab-pane.active');

                        const assignedVal = currentTabPane.find('input[name="assigned_value_product"]').val();
                        const allQuarterVal = currentTabPane.find('#allquarter').val();

                        // Convert to integers for safe comparison
                        const assigned = parseInt(assignedVal) || 0;
                        const allQuarter = parseInt(allQuarterVal) || 0;

                        if (allQuarter < assigned) {
                            // 🚫 Block tab switching
                            alert(`Tab switch blocked.\nReason: Planned total (${allQuarter}) must be Greater than or Equal to  assigned value (${assigned}).`);
                            return;
                        }

                        // ✅ Proceed with tab switch using Bootstrap's tab API
                        // Activate tab
                        $('#purchasePlanModal .nav-link').removeClass('active');
                        $('#purchasePlanModal .tab-pane').removeClass('active show');

                        tabLink.addClass('active');
                        tabPane.addClass('active show');

                    });

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $(document).on('click', "#purchaseplanmodal_checkbox", function () {
                        if ($(this).is(':checked')) {
                            var options = {
                                backdrop: 'static',
                                keyboard: false
                            };
                            $('#purchasePlanModal').modal(options);
                        }
                    });

                    // On modal close: uncheck and disable (grey out) the checkbox
                    $('#purchasePlanModal').on('hidden.bs.modal', function () {
                        const $checkbox = $('#purchaseplanmodal_checkbox');
                        //$checkbox.prop('checked', false);
                        $checkbox.prop('disabled', true); // Greys out
                    });


                    $(document).ready(function () {


                        $(document).on('keyup mouseup', "#monthly input", function (e) {
                            e.preventDefault();

                            var $container = $(this).closest('.purchaseplantable');

                            var classname = $(this).attr('class');
                            var idname = $(this).attr('id');

                            var fields = classname.split('_');
                            var sum = 0;
                            var rowsum = 0;

                            $container.find("." + classname).each(function () {
                                if (!isNaN(this.value) && this.value.length != 0) {
                                    sum += parseFloat(this.value);
                                }
                            });

                            $container.find("#" + fields[0] + "_total").val(sum.toFixed(0));

                            $container.find('#monthly input[id^="' + idname + '"]').each(function () {
                                if (!isNaN(this.value) && this.value.length != 0) {
                                    rowsum += parseFloat(this.value);
                                }
                            });

                            $container.find("#" + idname + "_total").val(rowsum.toFixed(0));

                            var monthlytotal = 0;
                            $container.find(".rowall").each(function () {
                                if (!isNaN(this.value) && this.value.length != 0) {
                                    monthlytotal += parseFloat(this.value);
                                }
                            });

                            $container.find("#rowall_total").val(monthlytotal.toFixed(0));

                            var quarter1 =
                                (parseInt($container.find("#row2_total").val()) || 0) +
                                (parseInt($container.find("#row3_total").val()) || 0) +
                                (parseInt($container.find("#row4_total").val()) || 0);

                            var quarter2 =
                                (parseInt($container.find("#row5_total").val()) || 0) +
                                (parseInt($container.find("#row6_total").val()) || 0) +
                                (parseInt($container.find("#row7_total").val()) || 0);

                            var quarter3 =
                                (parseInt($container.find("#row8_total").val()) || 0) +
                                (parseInt($container.find("#row9_total").val()) || 0) +
                                (parseInt($container.find("#row10_total").val()) || 0);

                            var quarter4 =
                                (parseInt($container.find("#row11_total").val()) || 0) +
                                (parseInt($container.find("#row12_total").val()) || 0) +
                                (parseInt($container.find("#row13_total").val()) || 0);

                            $container.find("#firstquarter").val(quarter1);
                            $container.find("#secondquarter").val(quarter2);
                            $container.find("#thirdquarter").val(quarter3);
                            $container.find("#fourthquarter").val(quarter4);

                            var allquarter = quarter1 + quarter2 + quarter3 + quarter4;
                            $container.find("#allquarter").val(allquarter);
                        });


                    });

                    $(document).ready(function () {


                        var acn = $('#company_acn_abn option:selected').val();


                        if (acn == "ACN") {

                            $('.companyacnabn').css('display', 'block');

                            $(".companyacnabn").mask("000 000 000", {
                                onChange: function () {
                                    // console.log($('.companyacnabn').val());
                                }
                            });

                        }
                        if (acn == "ABN") {
                            $('.companyacnabn').css('display', 'block');
                            $(".companyacnabn").mask("00 000 000 000", {
                                onChange: function () {
                                    // console.log($('.companyacnabn').val());
                                }
                            });
                        }
                        if (acn == "") {

                            $('.companyacnabn').css('display', 'none');
                        }


                        $("#company_acn_abn").change(function () {
                            var acn = $('#company_acn_abn option:selected').val();
                            console.log(acn);
                            if (acn == "ACN") {

                                $('.companyacnabn').css('display', 'block');

                                $(".companyacnabn").mask("000 000 000", {
                                    onChange: function () {
                                        //   console.log($('.companyacnabn').val());
                                    }
                                });

                            }
                            if (acn == "ABN") {

                                $('.companyacnabn').css('display', 'block');
                                $(".companyacnabn").mask("00 000 000 000", {
                                    onChange: function () {
                                        //  console.log($('.companyacnabn').val());
                                    }
                                });
                            }
                            if (acn == "") {

                                $('.companyacnabn').css('display', 'none');
                            }
                        });

                        $(document).on('change', "input[name^='uppercontent']", function () {

                            if ($('#uppercontent').is(':checked')) {

                                var options = {
                                    'backdrop': 'static',
                                    keyboard: false
                                };
                                $('#uppercontentmodal').modal(options)

                            } else {

                            }
                        });

                        $(document).on('change', "input[name^='lowercontent']", function () {

                            if ($('#lowercontent').is(':checked')) {

                                var options = {
                                    'backdrop': 'static',
                                    keyboard: false
                                };
                                $('#lowercontentmodal').modal(options)

                            } else {

                            }
                        });

                        $('a[data-toggle="tab"]').on("shown.bs.tab", function (e) {
                            var id = $(e.target).attr("href");
                            localStorage.setItem('selectedTabProfile', id)
                        });

                        var selectedTab = localStorage.getItem('selectedTabProfile');
                        if (selectedTab != null) {
                            $("a[data-toggle='tab'][href='" + selectedTab + "']").show();
                        }

                        $('#brandboats').on('change', function () {

                            let boat_id = $(this).val();
                            if (boat_id > 0) {
                                $("#finyear").css('display', 'block');
                            } else {

                                $("#finyear").css('display', 'none');
                            }
                        });

                        $('#financialyear').on('change', function () {

                            let year_id = $(this).val();
                            var idBoat = $('#brandboats').val();
                            if (year_id > 0) {

                                $.ajax({
                                    url: '/user/purchaseplan',
                                    type: 'POST',
                                    data: {
                                        year_id: year_id,
                                        boat_id: idBoat,
                                        user_id: {{$user->id}},
                                    },
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    success: function (res) {

                                        $('#purchaseplantable').html(res.html);
                                        $('#purchaseplantable').append(' <button type="submit" class="btn green-btn">Submit</button>');
                                    }
                                });

                            }
                        });


                        $('#t1').keyup(function () {
                            var str = $('#t1').val();
                            var upper_text = new RegExp('[A-Z]');
                            var lower_text = new RegExp('[a-z]');
                            var number_check = new RegExp('[0-9]');
                            var special_char = new RegExp('[!/\'^�$%&*()}{@#~?><>,|=_+�-\]');
                            var spaces = new RegExp('\\s');
                            var flag = 'T';
                            if (!str.match(spaces)) {
                                $('#d17').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> Spaces are not allowed ");
                                $('#d17').css("color", "green");
                            } else {
                                $('#d17').css("color", "red");
                                $('#d17').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> Spaces are not allowed");
                                flag = 'F';
                            }
                            if (str.match(upper_text)) {
                                $('#d12').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 uppercase character (min) ");
                                $('#d12').css("color", "green");
                            } else {
                                $('#d12').css("color", "red");
                                $('#d12').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 uppercase character (min)");
                                flag = 'F';
                            }
                            if (str.match(lower_text)) {
                                $('#d13').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span>1 lowercase character (min)");
                                $('#d13').css("color", "green");
                            } else {
                                $('#d13').css("color", "red");
                                $('#d13').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 lowercase character (min)");
                                flag = 'F';
                            }
                            if (str.match(special_char)) {
                                $('#d14').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 special character (min) ");
                                $('#d14').css("color", "green");
                            } else {
                                $('#d14').css("color", "red");
                                $('#d14').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 special character (min) ");
                                flag = 'F';
                            }
                            if (str.match(number_check)) {
                                $('#d15').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 1 numeric character (min)");
                                $('#d15').css("color", "green");
                            } else {
                                $('#d15').css("color", "red");
                                $('#d15').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 1 numeric character (min) ");
                                flag = 'F';
                            }
                            if (str.length > 7) {
                                $('#d16').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> 8 Characters (min) ");
                                $('#d16').css("color", "green");
                            } else {
                                $('#d16').css("color", "red");
                                $('#d16').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> 8 Characters (min) ");
                                flag = 'F';
                            }
                            if (flag == 'T') {
                                $("#d1").fadeOut();
                                $('#display_box').css("color", "green");
                                $('#display_box').html("<span class='glyphicon glyphicon-ok' aria-hidden='true'></span> " + str);
                            } else {
                                $("#d1").show();
                                $('#display_box').css("color", "red");
                                $('#display_box').html("<span class='glyphicon glyphicon-remove' aria-hidden='true'></span> " + str);
                            }
                        });
                        $('#t1').blur(function () {
                            $("#d1").fadeOut();
                        });
                        $('#t1').focus(function () {
                            $("#d1").show();
                        });
                        $("#ckb").change(function () {
                            var ckb_status = $("#ckb").prop('checked');
                            if (ckb_status) {
                                $('#t1').prop('type', 'text');
                            } else {
                                $('#t1').prop('type', 'password');
                            }
                        });
                        $('#eye').click(function () {
                            $('#t1').attr('type', $('#t1').is(':password') ? 'text' : 'password');
                            if ($('#t1').attr('type') === 'password') {
                                $('#eye').removeClass('fa-eye').addClass('fa-eye-slash');
                            } else {
                                $('#eye').removeClass('fa-eye-slash').addClass('fa-eye');
                            }
                        });
                        $('#boat').select2({
                            tags: true,
                        });
                        $('#part').select2({
                            tags: true,
                        });
                        $('#warranty').select2({
                            tags: true,
                        });
                        $('#marketplace').select2({
                            tags: true,
                        });
                        $('#preference_click').on('click', function (e) {
                            $.ajax({
                                url: "{{url('/product/users/editprofile/receive-orders')}}",
                                type: 'POST',
                                data: {
                                    {{--id: {{ $user->id }},--}}
                                    boat: $('#boat').val(),
                                    part: $('#part').val(),
                                    warranty: $('#warranty').val(),
                                    marketplace: $('#marketplace').val(),
                                    _token: '{{csrf_token()}}'
                                },
                                success: function (result) {
                                    $('#alert_box').show().text('Email Preferences Updated successfully.').delay(5000).fadeOut();
                                },
                                error: function (jqXHR, exception) {
                                    if (jqXHR.status === 422) {
                                        alert('Value is required');
                                    }
                                    if (jqXHR.status === 500) {
                                        alert('Everything should have at least one value for ');
                                    }
                                }
                            });
                        });
                        /**
                         * for showing edit item popup
                         */
                        $(document).on('click', "#edit-ship", function () {
                            $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                            var options = {
                                'backdrop': 'static'
                            };
                            $('#edit-modal').modal(options)
                        })

                        // on modal show
                        $('#edit-modal').on('show.bs.modal', function () {

                            event.preventDefault();
                            var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                            var row = el.closest(".data-row");
                            // get the data

                            var shipname = row.children("#shippingname").text();
                            var business_name = row.children("#businessname").text();
                            var first_name = row.children("#firstname").text();
                            var last_name = row.children("#lastname").text();
                            var address = row.children("#address").text();
                            var phone = row.children("#phone").text();
                            var zip = row.children("#zip").text();
                            var country = row.children("#country").text();
                            var state = row.children("#state").text();
                            var city = row.children("#city").text();
                            var method = row.children("#method").text();
                            var comments = row.children("#comments").text();
                            var ship_id = row.children("#de").val();

                            // fill the data in the input fields
                            $("#modal_shipping_name").val(shipname);
                            $("#modal_business_name").val(business_name);
                            $("#modal_first_name").val(first_name);
                            $("#modal_last_name").val(last_name);
                            $("#modal_address").val(address);
                            $("#modal_phone").val(phone);
                            $("#modal_country").val(country);
                            $("#modal_state").val(state);
                            $("#modal_city").val(city);
                            $("#modal_zip").val(zip);
                            $("#modal_method").val(method);
                            $("#modal_comments").val(comments);
                            $("#modal-ship-id").val(ship_id);

                        })

                        $('#edit-submit').on('click', function (event) {

                            var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                            var row = el.closest(".data-row");
                            var shippingname = $("#modal_shipping_name").val();
                            var address = $("#modal_address").val();
                            var phone = $("#modal_phone").val();
                            var country = $("#modal_country").val();
                            var state = $("#modal_state").val();
                            var city = $("#modal_city").val();
                            var zip = $("#modal_zip").val();
                            var model_method = $("#modal_method").val();
                            var modal_comments = $("#modal_comments").val();
                            var shippingid = $("#modal-ship-id").val();
                            var countryname = $("#modal_country :selected").text();
                            var statename = $("#modal_state").val();
                            var cityname = $("#modal_city").val();
                            var business_name = $("#modal_business_name").val();
                            var first_name = $("#modal_first_name").val();
                            var last_name = $("#modal_last_name").val();

                            if (shippingname == "") {
                                $('input[name="modal_shipping_name"]').focus();
                                $("#edit_error").text('Please Enter Shipping Name');
                                return false
                            }
                            if (business_name == "") {
                                $('input[name="modal_business_name"]').focus();
                                $("#edit_error").text('Please Enter Business Name');
                                return false
                            }
                            if (first_name == "") {
                                $('input[name="modal_first_name"]').focus();
                                $("#edit_error").text('Please Enter First Name');
                                return false
                            }
                            if (last_name == "") {
                                $('input[name="modal_last_name"]').focus();
                                $("#edit_error").text('Please Enter Last Name');
                                return false
                            }
                            if (address == "") {
                                $('input[name="modal_address"]').focus();
                                $("#edit_error").text('Please Enter Address');
                                return false
                            }
                            if (phone == "") {
                                $('input[name="modal_phone"]').focus();
                                $("#new_error").text('Please Enter Phone Number');
                                return false
                            }
                            if (zip == "") {
                                $('input[name="modal_zip"]').focus();
                                $("#edit_error").text('Please Enter Zip');
                                return false
                            }
                            if (country == "") {
                                $('input[name="modal_country"]').focus();
                                $("#edit_error").text('Please Select Country');
                                return false
                            }
                            if (state == "") {
                                $('input[name="modal_state"]').focus();
                                $("#edit_error").text('Please Select State');
                                return false
                            }
                            if (city == "") {
                                $('input[name="modal_city"]').focus();
                                $("#edit_error").text('Please Select City');
                                return false
                            }
                            if (model_method == "") {
                                $('input[name="modal_method"]').focus();
                                $("#edit_error").text('Please Select Shipping Method');
                                return false
                            }

                            $.ajax({
                                url: "{{url('/Shipping/edit')}}",
                                type: "POST",
                                data: {
                                    shippingname: shippingname,
                                    business_name: business_name,
                                    first_name: first_name,
                                    last_name: last_name,
                                    address: address,
                                    phone: phone,
                                    state: state,
                                    city: city,
                                    zip: zip,
                                    country: country,
                                    model_method: model_method,
                                    modal_comments: modal_comments,
                                    ship_id: shippingid,
                                    user_id:<?php echo $user->id; ?>,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {
                                    row.children("#shippingname").text(shippingname);
                                    row.children("#businessname").text(business_name);
                                    row.children("#firstname").text(first_name);
                                    row.children("#lastname").text(last_name);
                                    row.children("#address").text(address);
                                    row.children("#phone").text(phone);
                                    row.children("#zip").text(zip);
                                    row.children("#countryn").text(countryname);
                                    row.children("#staten").text(statename);
                                    row.children("#cityn").text(cityname);
                                    row.children("#method").text(model_method);
                                    row.children("#comments").text(modal_comments);
                                    event.preventDefault();
                                }
                            });

                        });
                        // on modal hide
                        $('#edit-modal').on('hide.bs.modal', function () {
                            $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                            $("#edit-form").trigger("reset");
                        })

                        $(document).on('click', "#add-item", function () {
                            var options = {
                                'backdrop': 'static'
                            };
                            $("#add_new_shipping").trigger("reset");
                            $('#add-new-modal').modal(options)
                        })
                        // on modal show
                        //  $('#add-new-modal').on('show.bs.modal', function () {
                        $('#add-submit').on('click', function (event) {

                            event.preventDefault();

                            var shipname = $('input[name="modal_shipping_name_new"]').val();
                            var business_name = $('input[name="modal_business_name_new"]').val();
                            var first_name = $('input[name="modal_first_name_new"]').val();
                            var last_name = $('input[name="modal_last_name_new"]').val();
                            var address = $('input[name="modal_address_new"]').val();
                            var phone = $('input[name="modal_phone_new"]').val();
                            var zip = $('input[name="modal_zip_new"]').val();
                            var city = $('input[name="modal_city_new"]').val();
                            var state = $('input[name="modal_state_new"]').val();
                            var country = $('#modal_country_new option:selected').val();
                            var req_method = $('#modal_method_new option:selected').val();
                            var comments = $('input[name="modal_comments_new"]').val();

                            if (shipname == "") {
                                $('input[name="modal_shipping_name_new"]').focus();
                                $("#new_error").text('Please Enter Shipping Name');
                                return false
                            }
                            if (business_name == "") {
                                $('input[name="modal_business_name_new"]').focus();
                                $("#new_error").text('Please Enter Business Name');
                                return false
                            }
                            if (first_name == "") {
                                $('input[name="modal_first_name_new"]').focus();
                                $("#new_error").text('Please Enter First Name');
                                return false
                            }
                            if (last_name == "") {
                                $('input[name="modal_last_name_new"]').focus();
                                $("#new_error").text('Please Enter Last Name');
                                return false
                            }
                            if (address == "") {
                                $('input[name="modal_address_new"]').focus();
                                $("#new_error").text('Please Enter Address');
                                return false
                            }
                            if (phone == "") {
                                $('input[name="modal_phone_new"]').focus();
                                $("#new_error").text('Please Enter Phone Number');
                                return false
                            }
                            if (zip == "") {
                                $('input[name="modal_zip_new"]').focus();
                                $("#new_error").text('Please Enter Zip');
                                return false
                            }
                            if (country == "") {
                                $('input[name="modal_country_new"]').focus();
                                $("#new_error").text('Please Select Country');
                                return false
                            }
                            if (state == "") {
                                $('input[name="modal_state_new"]').focus();
                                $("#new_error").text('Please Enter Zip');
                                return false
                            }
                            if (city == "") {
                                $('input[name="modal_city_new"]').focus();
                                $("#new_error").text('Please Enter Zip');
                                return false
                            }
                            if (req_method == "") {
                                $('input[name="modal_req_method_new"]').focus();
                                $("#new_error").text('Please Select Shipping Method');
                                return false
                            }

                            $.ajax({
                                url: "{{url('/Shipping/add-new')}}",
                                type: "POST",
                                data: {
                                    shipping_name: shipname,
                                    business_name: business_name,
                                    first_name: first_name,
                                    last_name: last_name,
                                    address: address,
                                    phone: phone,
                                    zip: zip,
                                    country: country,
                                    state: state,
                                    city: city,
                                    req_method: req_method,
                                    comments: comments,
                                    user_id:<?php echo $user->id; ?>,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {
                                    // alert('New Address added');
                                    $("#addresscolumns").append(res);
                                    $("#add_new_shipping").trigger("reset");
                                    event.preventDefault();
                                }
                            });

                        });
                        //  })
                        // on modal hide
                        $('#add-new-modal').on('hide.bs.modal', function () {
                            $("#add_new_shipping").trigger("reset");
                        })


                        $(document).on('click', "#delete-item", function () {
                            $(this).addClass('delete-item-trigger-clicked');
                            var dl = $(".delete-item-trigger-clicked");
                            var row = dl.closest(".data-row");
                            var ship_id = row.children("#de").val();
                            var del = $(this).data('del-id');
                            event.preventDefault();
                            if (confirm("Are you sure you want to Delete Address ID: " + del + '?')) {
                                $.ajax({
                                    url: "{{url('/Shipping/delete')}}",
                                    type: "POST",
                                    data: {
                                        ship_id: ship_id,
                                        user_id:<?php echo $user->id; ?>,
                                        _token: '{{csrf_token()}}',
                                    },
                                    dataType: 'json',
                                    success: function (res) {
                                        //  alert('Shipping Address Deleted');
                                        $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                        $('#ship_' + ship_id).remove();
                                        event.preventDefault();
                                    }
                                });
                            }
                        })

                        $(document).on('click', "#default", function () {
                            $(this).addClass('delete-item-trigger-clicked');
                            var dl = $(".delete-item-trigger-clicked");
                            var row = dl.closest(".data-row");
                            var ship_id = row.children("#de").val();
                            event.preventDefault();
                            if (confirm("Are you sure you want to set default address?")) {
                                $.ajax({
                                    url: "{{url('/Shipping/default')}}",
                                    type: "POST",
                                    data: {
                                        ship_id: ship_id,
                                        user_id:<?php echo $user->id; ?>,
                                        _token: '{{csrf_token()}}',
                                    },
                                    dataType: 'json',
                                    success: function (res) {
                                        // alert('Default Shipping Address Updated');
                                        location.reload();
                                        $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                        window.location.reload();
                                        //event.preventDefault();
                                    }
                                });
                            }
                        })


                        //Get states of the country
                        // $('#modal_country_new').on('change', function () {
                        //     let idCountry = this.value;
                        //     $("#modal_state_new").html('');
                        //     $.ajax({
                        //         url: '/api/fetch-states',
                        //         type: 'POST',
                        //         dataType: 'json',
                        //         headers: {
                        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        //         },
                        //         data: {
                        //             country_id: idCountry,
                        //         },
                        //         success: function (result) {
                        //             $('#modal_state_new').html('<option value="">Select State</option>');
                        //             $.each(result.states, function (key, value) {
                        //                 $("#modal_state_new").append('<option value="' + value
                        //                     .id + '">' + value.name + '</option>');
                        //             });
                        //             $('#modal_city_new').html('<option value="">Select City</option>');
                        //         }
                        //     });
                        // });
                        // $('#modal_country').on('change', function () {
                        //     let idCountry = this.value;
                        //     $("#modal_state").html('');
                        //     $.ajax({
                        //         url: '/api/fetch-states',
                        //         type: 'POST',
                        //         dataType: 'json',
                        //         headers: {
                        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        //         },
                        //         data: {
                        //             country_id: idCountry,
                        //         },
                        //         success: function (result) {
                        //             $('#modal_state').html('<option value="">Select State</option>');
                        //             $.each(result.states, function (key, value) {
                        //                 $("#modal_state").append('<option value="' + value
                        //                     .id + '">' + value.name + '</option>');
                        //             });
                        //             $('#modal_city').html('<option value="">Select City</option>');
                        //         }
                        //     });
                        // });
                        //
                        // //Get cities from the states
                        // $('#modal_state_new').on('change', function () {
                        //     let idState = this.value;
                        //     $("#modal_city_new").html('');
                        //     $.ajax({
                        //         url: '/api/fetch-cities',
                        //         type: 'POST',
                        //         dataType: 'json',
                        //         headers: {
                        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        //         },
                        //         data: {
                        //             state_id: idState,
                        //         },
                        //         success: function (res) {
                        //             $('#modal_city_new').html('<option value="">Select City</option>');
                        //             $.each(res.cities, function (key, value) {
                        //                 $("#modal_city_new").append('<option value="' + value
                        //                     .id + '">' + value.name + '</option>');
                        //             });
                        //         }
                        //     });
                        // });
                        // $('#modal_state').on('change', function () {
                        //     let idState = this.value;
                        //     $("#modal_city").html('');
                        //     $.ajax({
                        //         url: '/api/fetch-cities',
                        //         type: 'POST',
                        //         dataType: 'json',
                        //         headers: {
                        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        //         },
                        //         data: {
                        //             state_id: idState,
                        //         },
                        //         success: function (res) {
                        //             $('#modal_city').html('<option value="">Select City</option>');
                        //             $.each(res.cities, function (key, value) {
                        //                 $("#modal_city").append('<option value="' + value
                        //                     .id + '">' + value.name + '</option>');
                        //             });
                        //         }
                        //     });
                        // });

                    });
                        <?php $prosid = @$prospectivedealer->id == "" ? "0" : @$prospectivedealer->id;
                        $usid = @$prospectivedealer->user_id == "" ? "0" : @$prospectivedealer->user_id;
                        ?>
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
                    });

                    $('#note-submit').on('click', function () {

                        var note_desc = $("#note-description").val();

                        if (note_desc == "") {
                            alert('Please enter description');
                            return false;
                        }

                        $.ajax({
                            url: '/prospective/add-new-note',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'note_desc': note_desc,
                                'prospective_id': {{$prosid}},
                                'user_id': {{@$usid}},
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

                                finalDate = month + "/" + day + "/" + yr + " " + datespl[1];

                                let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +
                                    '<td><!-- <a id="edit-notes" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> --> &nbsp;' +
                                    '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteNotesRow($(this))" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash" style="color: #d52a1a"></i></a></td>' +
                                    '<td class="c">' + table_counter + '</td>' +
                                    '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                                    '<td class="created_date">' + finalDate + '</td>' +
                                    '<td class="created_by">' + result.name + '</td>' +
                                    '<td id="notes_desc" class="notes_desc preserveLines" data-value="' + result + '">' + result.notes + '</td>' +
                                    '</tr>';

                                $('#notes-table').append(html);
                                $("#note-description").val('');


                                $.ajax({
                                    url: '/prospective/admin-note-mail',
                                    type: 'POST',
                                    dataType: 'json',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    data: {
                                        'note_id': result.id,
                                        'prospective_id': {{$prosid}},
                                        'user_id': {{@$usid}},
                                    },
                                    success: function (result) {


                                    }
                                });
                            }
                        });

                    });

                    $(document).on('click', '#show-attachment-prospective', function () {


                        //console.log($(this).data('itemId'));
                        var attachment_id = $(this).data('itemId');
                        $.ajax({
                            url: "{{url('prospectivedealer/GetAttachments')}}",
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

                   // $('form:not(.purchase-plan-form)').on('submit', function (e) {
                    $('.purchase-plan-form').on('submit', function (e) {

                        var submitaction = ($("#actionnew").val());

                        e.preventDefault();

                        if (submitaction !== "later") {

                            var n = $("input:checked[name='physical_facilities_locatons[]").length;


                            if (n < 1) {
                                alert("Please Check at least one Check Box in Locations");
                                $('#physical_facilities_locatons').focus();
                                return false;
                            }

                            /*if ($('#physical_facilities_locatons').filter(':checked').length < 1) {
                                alert("Please Check at least one Check Box in Locations");
                                $('#physical_facilities_locatons').focus();
                                return false;
                            }*/
                            // do validation here
                            var datatable = document.getElementById("data_table");
                            var datatable_len = (datatable.rows.length);

                            var performancetable = document.getElementById("performance_table");
                            var performancetable_len = (performancetable.rows.length);

                            var attachmenttable = document.getElementById("attachment_table");
                            var attachmenttable_len = (attachmenttable.rows.length);

                            var bailmenttable = document.getElementById("bailment_table");
                            var bailmenttable_len = (bailmenttable.rows.length);


                            if (datatable_len == 2) {
                                alert('PREVIOUS BUSINESS EXPERIENCE (including non‐Marine) At least one entry is MANDATORY');
                                $('#new_employer').focus();
                                return false;
                            }

                            if (performancetable_len == 3) {
                                alert('Performance other brands At least one entry is MANDATORY');
                                $('#new_year').focus();
                                return false;
                            }

                            if (attachmenttable_len == 1) {
                                alert('Please provide your proposed business plan in support of your application as an attachment.');

                                $('#add-item-proposed').focus();
                                return false;
                            }

                            if (bailmenttable_len == 1) {
                                alert('APPLICANT FOR BAILMENT FACILITY At least one entry is MANDATORY');
                                $('#add-bailment').focus();
                                return false;
                            }

                            $("#actionnew").val("save");

                            document.getElementById('prospective_dealer').submit();

                            return true;
                        }
                    });

                    @if(@$prospectivedealer)
                    function delete_row(no) {
                        document.getElementById("row" + no + "").outerHTML = "";
                    }

                    function deleteperformance_row(no) {
                        document.getElementById("perform" + no + "").outerHTML = "";
                    }

                    function deletebailment_row(no) {

                        if (confirm("Are you sure you want to Delete")) {
                            $.ajax({
                                url: "{{url('/prospective/deletebailment')}}",
                                type: "POST",
                                data: {
                                    prospective_id: {{@$prospectivedealer->id}},
                                    id: no,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {
                                    document.getElementById("bailmentrow" + no + "").outerHTML = "";
                                }
                            });
                        }


                    }

                    function add_row() {

                        @if (!isset($formContents['previous_business_employer_show_required']) || $formContents['previous_business_employer_show_required'] == 1)
                        var new_employer = document.getElementById("new_employer").value;
                        @endif
                        @if (!isset($formContents['previous_business_position_show_required']) || $formContents['previous_business_position_show_required'] == 1)
                        var new_position = document.getElementById("new_position").value;
                        @endif
                        @if (!isset($formContents['previous_business_period_show_required']) || $formContents['previous_business_period_show_required'] == 1)
                        var new_period = document.getElementById("new_period").value;
                        @endif
                        @if (!isset($formContents['previous_business_city_show_required']) || $formContents['previous_business_city_show_required'] == 1)
                        var new_city = document.getElementById("new_city").value;
                        @endif
                        @if (!isset($formContents['previous_business_reason_show_required']) || $formContents['previous_business_reason_show_required'] == 1)
                        var new_reason = document.getElementById("new_reason").value;
                        @endif

                        /*<i title='Edit' id='edit_button"+table_len+"'  class='fas fa-edit' type='button' onclick='edit_row("+table_len+")'></i>*/
                        var table = document.getElementById("data_table");
                        var table_len = (table.rows.length) - 1;
                        var row = table.insertRow(table_len).outerHTML = "<tr id='row" + table_len + "'>" +
                            @if (!isset($formContents['previous_business_employer_show_required']) || $formContents['previous_business_employer_show_required'] == 1)
                                "<td id='employer_row" + table_len + "'><input type='text' class='form-control' id='employer_row' name='employer_row[]' value='" + new_employer + "' required></td>" +
                            @endif
                                @if (!isset($formContents['previous_business_position_show_required']) || $formContents['previous_business_position_show_required'] == 1)
                                "<td id='position_row" + table_len + "'><input type='text' class='form-control' id='position_row' name='position_row[]' value='" + new_position + "' required></td>" +
                            @endif
                                @if (!isset($formContents['previous_business_period_show_required']) || $formContents['previous_business_period_show_required'] == 1)
                                "<td id='period_row" + table_len + "'><input type='text' class='form-control' id='period_row' name='period_row[]' value='" + new_period + "' required></td>" +
                            @endif
                                @if (!isset($formContents['previous_business_city_show_required']) || $formContents['previous_business_city_show_required'] == 1)
                                "<td id='city_row" + table_len + "'><input type='text' class='form-control' id='city_row' name='city_row[]' value='" + new_city + "' required></td>" +
                            @endif
                                @if (!isset($formContents['previous_business_reason_show_required']) || $formContents['previous_business_reason_show_required'] == 1)
                                "<td id='reason_row" + table_len + "'><input type='text' class='form-control' id='reason_row' name='reason_row[]' value='" + new_reason + "' required></td>" +
                            @endif
                                "<td>  <i title='Delete' style='color: red;' class='fas fa-trash' type='button' onclick='delete_row(" + table_len + ")'></i></td></tr>";

                        document.getElementById("new_employer").value = "";
                        document.getElementById("new_position").value = "";
                        document.getElementById("new_period").value = "";
                        document.getElementById("new_city").value = "";
                        document.getElementById("new_reason").value = "";
                    }

                    function edit_row(no) {
                        document.getElementById("edit_button" + no).style.display = "none";
                        document.getElementById("save_button" + no).style.display = "block";

                        var employer = document.getElementById("employer_row" + no);
                        var position = document.getElementById("position_row" + no);
                        var period = document.getElementById("period_row" + no);
                        var city = document.getElementById("city_row" + no);
                        var reason = document.getElementById("reason_row" + no);

                        var employer_data = employer.innerHTML;
                        var position_data = position.innerHTML;
                        var period_data = period.innerHTML;
                        var city_data = city.innerHTML;
                        var reason_data = reason.innerHTML;

                        employer.innerHTML = "<input type='text' id='employer_text" + no + "' value='" + employer_data + "'>";
                        position.innerHTML = "<input type='text' id='position_text" + no + "' value='" + position_data + "'>";
                        period.innerHTML = "<input type='text' id='period_text" + no + "' value='" + period_data + "'>";
                        city.innerHTML = "<input type='text' id='city_text" + no + "' value='" + city_data + "'>";
                        reason.innerHTML = "<input type='text' id='reason_text" + no + "' value='" + reason_data + "'>";
                    }

                    function save_row(no) {
                        var employer_val = document.getElementById("employer_text" + no).value;
                        var position_val = document.getElementById("position_text" + no).value;
                        var period_val = document.getElementById("period_text" + no).value;
                        var city_val = document.getElementById("city_text" + no).value;
                        var reason_val = document.getElementById("reason_text" + no).value;

                        document.getElementById("employer_row" + no).innerHTML = employer_val;
                        document.getElementById("position_row" + no).innerHTML = position_val;
                        document.getElementById("period_row" + no).innerHTML = period_val;
                        document.getElementById("city_row" + no).innerHTML = city_val;
                        document.getElementById("reason_row" + no).innerHTML = reason_val;

                        document.getElementById("edit_button" + no).style.display = "block";
                        document.getElementById("save_button" + no).style.display = "none";
                    }


                    function addperformance_row() {
                        var new_year = document.getElementById("new_year").value;
                        var new_franchise = document.getElementById("new_franchise").value;
                        var new_new = document.getElementById("new_new").value;
                        var new_market = document.getElementById("new_market").value;
                        var new_used = document.getElementById("new_used").value;
                        var new_parts = document.getElementById("new_parts").value;
                        var new_service = document.getElementById("new_service").value;
                        var new_pf = document.getElementById("new_pf").value;

                        var table = document.getElementById("performance_table");
                        var table_len = (table.rows.length) - 1;
                        var row = table.insertRow(table_len).outerHTML = "<tr id='perform" + table_len + "'>" +
                            "<td id='year_row" + table_len + "'><input type='text' class='form-control' id='year_row' name='year_row[]' value='" + new_year + "' required></td>" +
                            "<td id='franchise_row" + table_len + "'><input type='text' class='form-control' id='franchise_row' name='franchise_row[]' value='" + new_franchise + "' required></td>" +
                            "<td id='new_row" + table_len + "'><input type='text' class='form-control' id='new_row' name='new_row[]' value='" + new_new + "' required></td>" +
                            "<td id='market_row" + table_len + "'><input class='form-control' type='number' oninput='limitDecimalPlaces(event, 2)' step='0.01' id='market_row' name='market_row[]' value='" + new_market + "' required></td>" +
                            "<td id='used_row" + table_len + "'><input type='text' class='form-control' id='used_row' name='used_row[]' value='" + new_used + "'></td>" +
                            "<td id='parts_row" + table_len + "'><input type='number' class='form-control' oninput='limitDecimalPlaces(event, 2)' step='0.01' id='parts_row' name='parts_row[]' value='" + new_parts + "' required></td>" +
                            "<td id='service_row" + table_len + "'><input type='number' class='form-control' oninput='limitDecimalPlaces(event, 2)' step='0.01' id='service_row' name='service_row[]' value='" + new_service + "' required></td>" +
                            "<td id='pf_row" + table_len + "'><input type='number' class='form-control' oninput='limitDecimalPlaces(event, 2)' step='0.01' id='pf_row' name='pf_row[]' value='" + new_pf + "' required></td>" +
                            "<td> <i title='Delete' style='color: red;' class='fas fa-trash' type='button' onclick='deleteperformance_row(" + table_len + ")'></i></td></tr>";

                        document.getElementById("new_year").value = "";
                        document.getElementById("new_franchise").value = "";
                        document.getElementById("new_new").value = "";
                        document.getElementById("new_market").value = "";
                        document.getElementById("new_used").value = "";
                        document.getElementById("new_parts").value = "";
                        document.getElementById("new_service").value = "";
                        document.getElementById("new_pf").value = "";
                    }

                    function limitDecimalPlaces(e, count) {
                        if (e.target.value.indexOf('.') == -1) {
                            return;
                        }
                        if ((e.target.value.length - e.target.value.indexOf('.')) > count) {
                            e.target.value = parseFloat(e.target.value).toFixed(count);
                        }
                    }

                    function addbailment_row() {
                        var newbailment_surname = document.getElementById("newbailment_surname").value;
                        var newbailment_name = document.getElementById("newbailment_name").value;
                        var newbailment_age = document.getElementById("newbailment_age").value;
                        var newbailment_dob = document.getElementById("newbailment_dob").value;
                        var newbailment_drno = document.getElementById("newbailment_drno").value;
                        var newbailment_drexpiry = document.getElementById("newbailment_drexpiry").value;
                        var newbailment_work = document.getElementById("newbailment_work").value;
                        var newbailment_mobile = document.getElementById("newbailment_mobile").value;
                        var newbailment_email = document.getElementById("newbailment_email").value;
                        var newbailment_residence = document.getElementById("newbailment_residence").value;
                        var newbailment_dateappointed = document.getElementById("newbailment_dateappointed").value;
                        var newbailment_share = document.getElementById("newbailment_share").value;
                        var newbailment_ownership = document.getElementById("newbailment_ownership").value;


                        var table = document.getElementById("bailment_table");
                        var table_len = (table.rows.length) - 1;
                        var row = table.insertRow(table_len).outerHTML = "<tr id='bailmentrow" + table_len + "'>" +
                            "<td id='bailment_surname_row" + table_len + "'><input type='text' id='bailment_surname_row' name='bailment_surname_row[]' value='" + newbailment_surname + "'></td>" +
                            "<td id='bailment_name_row" + table_len + "'><input type='text' id='bailment_name_row' name='bailment_name_row[]' value='" + newbailment_name + "'></td>" +
                            "<td id='bailment_age_row" + table_len + "'><input type='text' id='bailment_age_row' name='bailment_age_row[]' value='" + newbailment_age + "'></td>" +
                            "<td id='bailment_dob_row" + table_len + "'><input type='text' id='bailment_dob_row' name='bailment_dob_row[]' value='" + newbailment_dob + "'></td>" +
                            "<td id='bailment_drno_row" + table_len + "'><input type='text' id='bailment_drno_row' name='bailment_drno_row[]' value='" + newbailment_drno + "'></td>" +
                            "<td id='bailment_drexpiry_row" + table_len + "'><input type='text' id='bailment_drexpiry_row' name='bailment_drexpiry_row[]' value='" + newbailment_drexpiry + "'></td>" +
                            "<td id='bailment_work_row" + table_len + "'><input type='text' id='bailment_work_row' name='bailment_work_row[]' value='" + newbailment_work + "'></td>" +

                            "<td id='bailment_mobile_row" + table_len + "'><input type='text' id='bailment_mobile_row' name='bailment_mobile_row[]' value='" + newbailment_mobile + "'></td>" +
                            "<td id='bailment_email_row" + table_len + "'><input type='text' id='bailment_drno_row' name='bailment_email_row[]' value='" + newbailment_email + "'></td>" +
                            "<td id='bailment_residence_row" + table_len + "'><input type='text' id='bailment_residence_row' name='bailment_residence_row[]' value='" + newbailment_residence + "'></td>" +
                            "<td id='bailment_dateappointed_row" + table_len + "'><input type='text' id='bailment_dateappointed_row' name='bailment_dateappointed_row[]' value='" + newbailment_dateappointed + "'></td>" +
                            "<td id='bailment_share_row" + table_len + "'><input type='text' id='bailment_share_row' name='bailment_share_row[]' value='" + newbailment_share + "'></td>" +
                            "<td id='bailment_ownership_row" + table_len + "'><input type='text' id='bailment_ownership_row' name='bailment_ownership_row[]' value='" + newbailment_ownership + "'></td>" +
                            "<td>  <i title='Delete' style='color: red;' class='fas fa-trash' type='button' onclick='deletebailment_row(" + table_len + ")'></i></td></tr>";

                        document.getElementById("newbailment_surname").value = "";
                        document.getElementById("newbailment_name").value = "";
                        document.getElementById("newbailment_age").value = "";
                        document.getElementById("newbailment_dob").value = "";
                        document.getElementById("newbailment_drno").value = "";

                        document.getElementById("newbailment_drexpiry").value = "";
                        document.getElementById("newbailment_work").value = "";
                        document.getElementById("newbailment_mobile").value = "";
                        document.getElementById("newbailment_email").value = "";
                        document.getElementById("newbailment_residence").value = "";
                        document.getElementById("newbailment_dateappointed").value = "";
                        document.getElementById("newbailment_share").value = "";
                        document.getElementById("newbailment_ownership").value = "";
                    }

                    function submitFormValidate() {
                        var re = /^\w+([-+.'][^\s]\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*$/;


                        var surname = $('#newbailment_surname').val();
                        var givenname = $('#newbailment_name').val();
                        var age = $('#newbailment_age').val();
                        var dob = $('#newbailment_dob').val();
                        var drivingno = $('#newbailment_drno').val();
                        var drivingexpiry = $('#newbailment_drexpiry').val();
                        var work = $('#newbailment_work').val();
                        var mobile = $('#newbailment_mobile').val();
                        var bailmentemail = $('#newbailment_email').val();
                        var residence = $('#newbailment_residence').val();

                        var city = $('#newbailment_city').val();
                        var state = $('#newbailment_state').val();
                        var country = $('#newbailment_country').val();
                        var zip = $('#newbailment_zip').val();
                        var years_living = $('#newbailment_yearsliving').val();

                        var dateappointed = $('#newbailment_dateappointed').val();

                        var ownership = $('#newbailment_ownership').val();

                        var share = $('input[name=optradio]').filter(':checked').val();


                        var emailFormat = re.test($("#newbailment_email").val()); // This return result in Boolean type

                        if (surname.trim() == '') {
                            alert('Please enter your Surname.');
                            $('#newbailment_surname').focus();
                            return false;
                        } else if (givenname.trim() == '') {
                            alert('Please enter your Given Name/s.');
                            $('#newbailment_name').focus();
                            return false;
                        } else if (age.trim() == '') {
                            alert('Please enter your Age.');
                            $('#newbailment_age').focus();
                            return false;
                        } else if (dob.trim() == '') {
                            alert('Please enter your  Date of Birth .');
                            $('#newbailment_dob').focus();
                            return false;
                        } else if (drivingno.trim() == '') {
                            alert('Please enter your  Driver’s License No: ');
                            $('#newbailment_drno').focus();
                            return false;
                        } else if (drivingexpiry.trim() == '') {
                            alert('Please enter your  Driver\'s License Expiry');
                            $('#newbailment_drexpiry').focus();
                            return false;
                        } else if (mobile.trim() == '') {
                            alert('Please enter your Mobile Telephone.');
                            $('#newbailment_mobile').focus();
                            return false;
                        } else if (!emailFormat) {
                            alert('Please enter valid email.');
                            $('#newbailment_email').focus();
                            return false;
                        } else if (residence.trim() == '') {
                            alert('Please enter your  Address');
                            $('#newbailment_residence').focus();
                            return false;
                        } else if (city.trim() == '') {
                            alert('Please enter your  City');
                            $('#newbailment_city').focus();
                            return false;
                        } else if (state.trim() == '') {
                            alert('Please enter your  State');
                            $('#newbailment_state').focus();
                            return false;
                        } else if (country.trim() == '') {
                            alert('Please enter your  Country');
                            $('#newbailment_country').focus();
                            return false;
                        } else if (zip.trim() == '') {
                            alert('Please enter your  Zip');
                            $('#newbailment_zip').focus();
                            return false;
                        } else if (years_living.trim() == '') {
                            alert('Please enter your  Years Living There');
                            $('#newbailment_yearsliving').focus();
                            return false;
                        } else if (dateappointed.trim() == '') {
                            alert('Please enter your  Date Appointed Director ');
                            $('#newbailment_dateappointed').focus();
                            return false;
                        } else if (typeof share === "undefined") {
                            alert('Please check  Shareholder (Yes / No) .');
                            $('#newbailment_share').focus();
                            return false;
                        } else if (ownership.trim() == '') {
                            alert('Please enter  % Ultimate Beneficial Ownership: ');
                            $('#newbailment_ownership').focus();
                            return false;
                        } else {


                            $.ajax({
                                url: "{{url('/prospective/savebailment')}}",
                                type: "POST",
                                data: {
                                    prospective_id: {{@$prospectivedealer->id}},
                                    user_id: {{@$prospectivedealer->user_id}},
                                    surname: surname,
                                    givenname: givenname,
                                    age: age,
                                    dob: dob,
                                    drno: drivingno,
                                    drexpiry: drivingexpiry,
                                    work: work,
                                    mobile: mobile,
                                    email: bailmentemail,
                                    address: residence,
                                    city: city,
                                    state: state,
                                    country: country,
                                    zip: zip,
                                    years_living: years_living,
                                    dateappointed: dateappointed,
                                    share_holder: share,
                                    ownership: ownership,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {

                                    var table = document.getElementById("bailment_table");
                                    var table_len = (table.rows.length) - 1;
                                    if (table_len == 0) {
                                        table_len = table_len + 1;
                                    }

                                    console.log(table_len);
                                    var row = table.insertRow(table_len).outerHTML = "<tr id='bailmentrow" + res + "'>" +
                                        "<td><a id='edit-item' data-item-id='" + res + "' style='margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;' title='Edit'><i class='fas fa-edit'></i></a> <i title='Delete' style='color: red;' class='fas fa-trash' type='button' onclick='deletebailment_row(" + res + ")'></i></td>" +
                                        "<td><span id='bailment_surname_row" + res + "'>" + surname + "</span>  " + givenname + "</td>" +
                                        "<td style='display: none;' id='bailment_name_row" + res + "'>" + givenname + "</td>" +
                                        "<td id='bailment_age_row" + res + "'>" + age + "</td>" +
                                        "<td id='bailment_dob_row" + res + "'>" + dob + "</td>" +
                                        "<td><span id='bailment_drno_row" + res + "'" + drivingno + "</span> " + drivingexpiry + "</td>" +
                                        "<td style='display: none;' id='bailment_drexpiry_row" + res + "'>" + drivingexpiry + "</td>" +
                                        "<td id='bailment_work_row" + res + "'>" + work + "</td>" +

                                        "<td id='bailment_mobile_row" + res + "'>" + mobile + "</td>" +
                                        "<td id='bailment_email_row" + res + "'>" + bailmentemail + "</td>" +
                                        "<td><span id='bailment_residence_row" + res + "'>" + residence + "</span> " + city + " " + state + " " + country + " " + zip + " (" + years_living + ")</td>" +

                                        "<td id='bailment_city_row" + res + "' style='display: none;'>" + city + "</td>" +
                                        "<td id='bailment_state_row" + res + "' style='display: none;'>" + state + "</td>" +
                                        "<td id='bailment_country_row" + res + "' style='display: none;'>" + country + "</td>" +
                                        "<td id='bailment_zip_row" + res + "'style='display: none;'>" + zip + "</td>" +
                                        "<td id='bailment_yearsliving_row" + res + "' style='display: none;'>" + years_living + "</td>" +


                                        "<td id='bailment_dateappointed_row" + res + "'>" + dateappointed + "</td>" +
                                        "<td id='bailment_share_row" + res + "'>" + share + "</td>" +
                                        "<td id='bailment_ownership_row" + res + "'>" + ownership + "</td></tr>";


                                    $('#newbailment_surname').val('');
                                    $('#newbailment_name').val('');
                                    $('#newbailment_age').val('');
                                    $('#newbailment_dob').val('');
                                    $('#newbailment_drno').val('');
                                    $('#newbailment_drexpiry').val('');
                                    $('#newbailment_work').val('');
                                    $('#newbailment_mobile').val('');
                                    $('#newbailment_email').val('');
                                    $('#newbailment_residence').val('');
                                    $('#newbailment_city').val('');
                                    $('#newbailment_state').val('');
                                    $('#newbailment_country').val('');
                                    $('#newbailment_zip').val('');
                                    $('#newbailment_yearsliving').val('');
                                    $('#newbailment_dateappointed').val('');
                                    $('#newbailment_share').val('');
                                    $('#newbailment_ownership').val('');

                                    $('#add-new-modal-bailment').modal('hide');
                                }
                            });


                        }
                    }

                    function submitFormValidateEdit() {
                        var re = /^\w+([-+.'][^\s]\w+)*@\w+([-.]\w+)*\.\w+([-.]\w+)*$/;


                        var surname = $('#newbailment_surname_edit').val();
                        var givenname = $('#newbailment_name_edit').val();
                        var age = $('#newbailment_age_edit').val();
                        var dob = $('#newbailment_dob_edit').val();
                        var drivingno = $('#newbailment_drno_edit').val();
                        var drivingexpiry = $('#newbailment_drexpiry_edit').val();
                        var work = $('#newbailment_work_edit').val();
                        var mobile = $('#newbailment_mobile_edit').val();
                        var bailmentemail = $('#newbailment_email_edit').val();
                        var residence = $('#newbailment_residence_edit').val();

                        var city = $('#newbailment_city_edit').val();
                        var state = $('#newbailment_state_edit').val();
                        var country = $('#newbailment_country_edit').val();
                        var zip = $('#newbailment_zip_edit').val();
                        var years_living = $('#newbailment_yearsliving_edit').val();

                        var dateappointed = $('#newbailment_dateappointed_edit').val();

                        var ownership = $('#newbailment_ownership_edit').val();
                        var share = $('input[name=optradioedit]').filter(':checked').val();

                        var emailFormat = re.test($("#newbailment_email_edit").val()); // This return result in Boolean type

                        var bailment_id = $('#bailment_id_edit').val();
                        if (surname.trim() == '') {
                            alert('Please enter your Surname.');
                            $('#newbailment_surname_edit').focus();
                            return false;
                        } else if (givenname.trim() == '') {
                            alert('Please enter your Given Name/s.');
                            $('#newbailment_name_edit').focus();
                            return false;
                        } else if (age.trim() == '') {
                            alert('Please enter your Age.');
                            $('#newbailment_age_edit').focus();
                            return false;
                        } else if (dob.trim() == '') {
                            alert('Please enter your  Date of Birth .');
                            $('#newbailment_dob_edit').focus();
                            return false;
                        } else if (drivingno.trim() == '') {
                            alert('Please enter your  Driver’s License No: ');
                            $('#newbailment_drno_edit').focus();
                            return false;
                        } else if (drivingexpiry.trim() == '') {
                            alert('Please enter your  Driver\'s License Expiry');
                            $('#newbailment_drexpiry_edit').focus();
                            return false;
                        } else if (mobile.trim() == '') {
                            alert('Please enter your Mobile Telephone.');
                            $('#newbailment_mobile_edit').focus();
                            return false;
                        } else if (!emailFormat) {
                            alert('Please enter valid email.');
                            $('#newbailment_email_edit').focus();
                            return false;
                        } else if (residence.trim() == '') {
                            alert('Please enter your  Address');
                            $('#newbailment_residence_edit').focus();
                            return false;
                        } else if (city.trim() == '') {
                            alert('Please enter your  City');
                            $('#newbailment_city_edit').focus();
                            return false;
                        } else if (state.trim() == '') {
                            alert('Please enter your  State');
                            $('#newbailment_state_edit').focus();
                            return false;
                        } else if (country.trim() == '') {
                            alert('Please enter your  Country');
                            $('#newbailment_country_edit').focus();
                            return false;
                        } else if (zip.trim() == '') {
                            alert('Please enter your  Zip');
                            $('#newbailment_zip_edit').focus();
                            return false;
                        } else if (years_living.trim() == '') {
                            alert('Please enter your  Years Living There');
                            $('#newbailment_yearsliving_edit').focus();
                            return false;
                        } else if (dateappointed.trim() == '') {
                            alert('Please enter your  Date Appointed Director ');
                            $('#newbailment_dateappointed_edit').focus();
                            return false;
                        } else if (share.trim() == '') {
                            alert('Please check  Shareholder (Yes / No) .');
                            $('#newbailment_share_edit').focus();
                            return false;
                        } else if (ownership.trim() == '') {
                            alert('Please enter  % Ultimate Beneficial Ownership: ');
                            $('#newbailment_ownership_edit').focus();
                            return false;
                        } else {


                            $.ajax({
                                url: "{{url('/prospective/editbailment')}}",
                                type: "POST",
                                data: {
                                    bailement_id: bailment_id,
                                    prospective_id: {{@$prospectivedealer->id}},
                                    user_id: {{@$prospectivedealer->user_id}},
                                    surname: surname,
                                    givenname: givenname,
                                    age: age,
                                    dob: dob,
                                    drno: drivingno,
                                    drexpiry: drivingexpiry,
                                    work: work,
                                    mobile: mobile,
                                    email: bailmentemail,
                                    address: residence,
                                    city: city,
                                    state: state,
                                    country: country,
                                    zip: zip,
                                    years_living: years_living,
                                    dateappointed: dateappointed,
                                    share_holder: share,
                                    ownership: ownership,
                                    _token: '{{csrf_token()}}',
                                },
                                dataType: 'json',
                                success: function (res) {

                                    var table = document.getElementById("bailment_table");
                                    var table_len = (table.rows.length) - 1;
                                    $("#bailmentrow" + bailment_id).html(
                                        "<td><a id='edit-item' data-item-id='" + bailment_id + "' style='margin: 0 auto;display: inline;cursor: pointer;color: #1a4d80;' title='Edit'><i class='fas fa-edit'></i></a> <i title='Delete' style='color: red;' class='fas fa-trash' type='button' onclick='deletebailment_row(" + bailment_id + ")'></i></td>" +
                                        "<td><span id='bailment_surname_row" + bailment_id + "'>" + surname + "</span> " + givenname + "</td>" +
                                        "<td style='display: none;' id='bailment_name_row" + bailment_id + "'>" + givenname + "</td>" +
                                        "<td id='bailment_age_row" + bailment_id + "'>" + age + "</td>" +
                                        "<td id='bailment_dob_row" + bailment_id + "'>" + dob + "</td>" +
                                        "<td><span id='bailment_drno_row" + bailment_id + "'>" + drivingno + "</span> " + drivingexpiry + "</td>" +
                                        "<td  style='display: none;' id='bailment_drexpiry_row" + bailment_id + "'>" + drivingexpiry + "</td>" +
                                        "<td id='bailment_work_row" + bailment_id + "'>" + work + "</td>" +

                                        "<td id='bailment_mobile_row" + bailment_id + "'>" + mobile + "</td>" +
                                        "<td id='bailment_email_row" + bailment_id + "'>" + bailmentemail + "</td>" +

                                        "<td><span id='bailment_residence_row" + bailment_id + "'>" + residence + "</span> " + city + " " + state + " " + country + " " + zip + " (" + years_living + ")</td>" +

                                        "<td id='bailment_city_row" + bailment_id + "' style='display: none;'>" + city + "</td>" +
                                        "<td id='bailment_state_row" + bailment_id + "' style='display: none;'>" + state + "</td>" +
                                        "<td id='bailment_country_row" + bailment_id + "' style='display: none;'>" + country + "</td>" +
                                        "<td id='bailment_zip_row" + bailment_id + "'style='display: none;'>" + zip + "</td>" +
                                        "<td id='bailment_yearsliving_row" + bailment_id + "' style='display: none;'>" + years_living + "</td>" +


                                        "<td id='bailment_dateappointed_row" + bailment_id + "'>" + dateappointed + "</td>" +
                                        "<td id='bailment_share_row" + bailment_id + "'>" + share + "</td>" +
                                        "<td id='bailment_ownership_row" + bailment_id + "'>" + ownership + "</td></tr>");


                                    $('#newbailment_surname_edit').val('');
                                    $('#newbailment_name_edit').val('');
                                    $('#newbailment_age_edit').val('');
                                    $('#newbailment_dob_edit').val('');
                                    $('#newbailment_drno_edit').val('');
                                    $('#newbailment_drexpiry_edit').val('');
                                    $('#newbailment_work_edit').val('');
                                    $('#newbailment_mobile_edit').val('');
                                    $('#newbailment_email_edit').val('');
                                    $('#newbailment_residence_edit').val('');
                                    $('#newbailment_city_edit').val('');
                                    $('#newbailment_state_edit').val('');
                                    $('#newbailment_country_edit').val('');
                                    $('#newbailment_zip_edit').val('');
                                    $('#newbailment_yearsliving_edit').val('');
                                    $('#newbailment_dateappointed_edit').val('');
                                    $('#newbailment_share_edit').val('');
                                    $('#newbailment_ownership_edit').val('');
                                    $('#edit-modal-bailment').modal('hide');
                                }
                            });


                        }
                    }
                    @endif

                </script>

            @endpush





            <!-- Attachment Modal -->
            <div class="modal fade" id="edit-modal" tabindex="-1" role="dialog" aria-labelledby="edit-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">Edit Address</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" id="attachment-body-content">

                            <div class="card text-white bg-dark mb-0">
                                <div class="card-body">
                                    <!-- desc -->
                                    <span id="edit_error" style="color: red;"></span>
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">Shipping Alias Name</label>
                                        <input type="text" name="modal_shipping_name" class="form-control"
                                               id="modal_shipping_name" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">Business Name</label>
                                        <input type="text" name="modal_business_name" class="form-control"
                                               id="modal_business_name" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">First Name</label>
                                        <input type="text" name="modal_first_name" class="form-control"
                                               id="modal_first_name" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">Last Name</label>
                                        <input type="text" name="modal_last_name" class="form-control"
                                               id="modal_last_name" required>
                                    </div>
                                    <!-- /desc -->
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">Address</label>
                                        <input type="text" name="modal_address" class="form-control"
                                               id="modal_address" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">Phone</label>
                                        <input type="text" name="modal_phone" class="form-control"
                                               id="modal_phone" required>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">City</label>
                                        <input type="text" name="modal_city" class="form-control"
                                               id="modal_city" value="" required>
                                        {{--                                <select id="modal_city" class="form-control" name="modal_city" required>--}}
                                        {{--                                    <option value="">Select City</option>--}}
                                        {{--                                    @foreach ($states as $data)--}}
                                        {{--                                        <option value="{{$data->id}}">--}}
                                        {{--                                            {{$data->name}}--}}
                                        {{--                                        </option>--}}
                                        {{--                                    @endforeach--}}
                                        {{--                                </select>--}}
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">State</label>
                                        <input type="text" name="modal_state" id="modal_state" class="form-control"
                                               value="" required>
                                        {{--                                <select id="modal_state" class="form-control" name="modal_state" required>--}}
                                        {{--                                    <option value="">Select State</option>--}}
                                        {{--                                    @foreach ($states as $data)--}}
                                        {{--                                        <option value="{{$data->id}}">--}}
                                        {{--                                            {{$data->name}}--}}
                                        {{--                                        </option>--}}
                                        {{--                                    @endforeach--}}
                                        {{--                                </select>--}}
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">Country</label>
                                        <select id="modal_country" class="form-control" name="modal_country" required>
                                            <option value="">Select Country</option>
                                            @foreach ($countries as $data)
                                                <option value="{{$data->id}}">
                                                    {{$data->name}}
                                                </option>

                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">Zip</label>
                                        <input type="text" name="modal_zip" class="form-control"
                                               id="modal_zip" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">Method</label>
                                        <select name="modal_method" class="form-control" id="modal_method" required>

                                            <option value="">Select Req Shipping Carrier
                                            </option>
                                            <option value="1">AAA
                                                Cooper
                                            </option>
                                            <option value="2">ABF
                                            </option>
                                            <option value="3">Averitt
                                            </option>
                                            <option value="4">CC
                                                Truck
                                            </option>
                                            <option value="5">
                                                CEB Trucking
                                            </option>
                                            <option value="6">
                                                Central Freight
                                            </option>
                                            <option value="7">Conway
                                            </option>
                                            <option value="8">DHL
                                            </option>
                                            <option value="9">EBT
                                                Freight
                                            </option>
                                            <option value="10">Estes
                                            </option>
                                            <option value="11">
                                                Express Boat Transport
                                            </option>
                                            <option value="12">FedEx
                                            </option>
                                            <option value="13">HDL
                                            </option>
                                            <option value="14">Holland
                                            </option>
                                            <option value="15">
                                                Horizon Transport
                                            </option>
                                            <option value="16">
                                                HQ Marine Transportation
                                            </option>
                                            <option value="17">
                                                LaserShip
                                            </option>
                                            <option value="18">
                                                Miscellaneous
                                            </option>
                                            <option value="19">Oak
                                                Harbor
                                            </option>
                                            <option value="20">ODFL
                                            </option>
                                            <option value="21">OnTrac
                                            </option>
                                            <option value="22">
                                                Peninsula
                                            </option>
                                            <option value="23">
                                                Peters & May Transportation
                                            </option>
                                            <option value="24">Pilot
                                            </option>
                                            <option value="25">
                                                R+L Carriers
                                            </option>
                                            <option value="26">RDWY
                                            </option>
                                            <option value="27">
                                                Roadrunner
                                            </option>
                                            <option value="28">Ryder
                                            </option>
                                            <option value="29">SAIA
                                            </option>
                                            <option value="30">SEFL
                                                (Pro)
                                            </option>
                                            <option value="31">TNT
                                            </option>
                                            <option value="31">
                                                Trans Global
                                            </option>
                                            <option value="33">UPS
                                            </option>

                                            <option value="34">
                                                Volunteer Marine Transport
                                            </option>
                                            <option value="35">XPO
                                            </option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">Comments</label>
                                        <input type="text" name="modal_comments" class="form-control"
                                               id="modal_comments" required>
                                    </div>
                                </div>

                            </div>
                            <input type="hidden" name="modal-ship-id" class="form-control" id="modal-ship-id"
                                   required>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn green-btn" id="edit-submit" data-dismiss="modal">Update
                            </button>
                            <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Attachment Modal -->

            <!-- Attachment Modal -->
            <div class="modal fade" id="add-new-modal" tabindex="-1" role="dialog" aria-labelledby="add-modal-label"
                 aria-hidden="true">
                <form name="add_new_shipping" id="add_new_shipping">
                    <div class="modal-dialog modal-lg" role="document">

                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="edit-modal-label">Add New Address</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                        aria-hidden="true">&times;</span>
                                </button>
                            </div>

                            <div class="modal-body" id="attachment-body-content">

                                <div class="card text-white bg-dark mb-0">
                                    <div class="card-body">
                                        <span id="new_error" style="color: red;"></span>
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">Shipping Alias
                                                Name</label>
                                            <input type="text" name="modal_shipping_name_new" class="form-control"
                                                   id="modal_shipping_name_new" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">Business Name</label>
                                            <input type="text" name="modal_business_name_new" class="form-control"
                                                   id="modal_business_name_new" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">First Name</label>
                                            <input type="text" name="modal_first_name_new" class="form-control"
                                                   id="modal_first_name_new" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">Last Name</label>
                                            <input type="text" name="modal_last_name_new" class="form-control"
                                                   id="modal_shipping_name_new" required>
                                        </div>
                                        <!-- /desc -->
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">Address</label>
                                            <input type="text" name="modal_address_new" class="form-control"
                                                   id="modal_address_new" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">Phone</label>
                                            <input type="number" name="modal_phone_new" class="form-control"
                                                   id="modal_phone_new" required>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">City</label>

                                            {{--                                    <select id="modal_city_new" class="form-control" name="modal_city_new" required>--}}
                                            {{--                                    </select>--}}
                                            <input id="modal_city_new" class="form-control" name="modal_city_new"
                                                   required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">State</label>

                                            {{--                                    <select id="modal_state_new" class="form-control" name="modal_state_new"--}}
                                            {{--                                            required>--}}
                                            {{--                                    </select>--}}
                                            <input id="modal_state_new" class="form-control" name="modal_state_new"
                                                   required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">Country</label>

                                            <select id="modal_country_new" class="form-control" name="modal_country_new"
                                                    required>
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $data)
                                                    <option value="{{$data->id}}">
                                                        {{$data->name}}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">Zip</label>
                                            <input type="text" name="modal_zip_new" class="form-control"
                                                   id="modal_zip_new" required>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">Shipping Method</label>

                                            <select name="modal_method_new" class="form-control" id="modal_method_new"
                                                    required>

                                                <!--                                        <option value="">Select Req Shipping Carrier
                                                                                        </option>
                                                                                        <option value="1">AAA
                                                                                            Cooper
                                                                                        </option>
                                                                                        <option value="2">ABF
                                                                                        </option>
                                                                                        <option value="3">Averitt
                                                                                        </option>
                                                                                        <option value="4">CC
                                                                                            Truck
                                                                                        </option>
                                                                                        <option value="5">
                                                                                            CEB Trucking
                                                                                        </option>
                                                                                        <option value="6">
                                                                                            Central Freight
                                                                                        </option>
                                                                                        <option value="7">Conway
                                                                                        </option>
                                                                                        <option value="8" selected>DHL
                                                                                        </option>
                                                                                        <option value="9">EBT
                                                                                            Freight
                                                                                        </option>
                                                                                        <option value="10">Estes
                                                                                        </option>
                                                                                        <option value="11">
                                                                                            Express Boat Transport
                                                                                        </option>
                                                                                        <option value="12">FedEx
                                                                                        </option>
                                                                                        <option value="13">HDL
                                                                                        </option>
                                                                                        <option value="14">Holland
                                                                                        </option>
                                                                                        <option value="15">
                                                                                            Horizon Transport
                                                                                        </option>
                                                                                        <option value="16">
                                                                                            HQ Marine Transportation
                                                                                        </option>
                                                                                        <option value="17">
                                                                                            LaserShip
                                                                                        </option>
                                                                                        <option value="18">
                                                                                            Miscellaneous
                                                                                        </option>
                                                                                        <option value="19">Oak
                                                                                            Harbor
                                                                                        </option>
                                                                                        <option value="20">ODFL
                                                                                        </option>
                                                                                        <option value="21">OnTrac
                                                                                        </option>
                                                                                        <option value="22">
                                                                                            Peninsula
                                                                                        </option>
                                                                                        <option value="23">
                                                                                            Peters & May Transportation
                                                                                        </option>
                                                                                        <option value="24">Pilot
                                                                                        </option>
                                                                                        <option value="25">
                                                                                            R+L Carriers
                                                                                        </option>
                                                                                        <option value="26">RDWY
                                                                                        </option>
                                                                                        <option value="27">
                                                                                            Roadrunner
                                                                                        </option>
                                                                                        <option value="28">Ryder
                                                                                        </option>
                                                                                        <option value="29">SAIA
                                                                                        </option>
                                                                                        <option value="30">SEFL
                                                                                            (Pro)
                                                                                        </option>
                                                                                        <option value="31">TNT
                                                                                        </option>
                                                                                        <option value="31">
                                                                                            Trans Global
                                                                                        </option>
                                                                                        <option value="33">UPS
                                                                                        </option>

                                                                                        <option value="34">
                                                                                            Volunteer Marine Transport
                                                                                        </option>
                                                                                        <option value="35">XPO
                                                                                        </option>-->
                                                <option value="">Select Req Shipping Carrier</option>
                                                @foreach($ship as $shipping)
                                                    <option
                                                        value="{{ $shipping->id }}" {{ $shipping->carrier == "DHL" ? 'selected' : '' }}>{{ $shipping->carrier }}</option>
                                                @endforeach
                                            </select>

                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label" for="modal-input-id">Comments</label>
                                            <input type="text" name="modal_comments_new" class="form-control"
                                                   id="modal_comments_new" required>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn green-btn" id="add-submit" data-dismiss="modal">Submit
                                </button>
                                <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                            </div>


                        </div>


                    </div>
                </form>
            </div>
            <!-- /Attachment Modal -->

@endsection
