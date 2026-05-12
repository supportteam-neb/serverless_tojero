@extends($extend)
<?php
if ($_GET[ 'page' ] == 'dealer') {
    ?>
@section('title', 'Edit '.($orgsettings->dealers ?? 'Dealer'))
    <?php
}elseif ($_GET[ 'page' ] == 'admin') {
    ?>
@section('title', 'Edit Admin')
    <?php
}
?>


@section($showcontent)
    <div class="container edit-main">
        <div class="justify-content-center">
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
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            @if (\Session::has('error'))
                <div class="alert alert-danger">
                    <p>{{ \Session::get('error') }}</p>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    {{-- <span class="float-right">
                     <a class="btn btn-primary" href="{{ route('users.index') }}">Users</a>
                 </span>--}}

                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link {{ (old('tabuser') ?? session('tabuser')) == 'home-tab' ? 'active' : '' }}"
                               id="home-tab" data-toggle="tab" data-tab-group="tabuser" href="#home" role="tab"
                               aria-controls="home" aria-selected="true">
                                Edit User: {{$user['email']}}</a>
                        </li>

                        @if($user['parent_company'] == 0)
                            @if($_GET['page']=='dealer')
                                <li class="nav-item">
                                    <a class="nav-link {{ (old('tabuser') ?? session('tabuser')) == 'schedule-tab' ? 'active' : '' }}"
                                       id="schedule-tab" data-toggle="tab" data-tab-group="tabuser" href="#schedule"
                                       role="tab"
                                       aria-controls="schedule" aria-selected="false">Shipping Address</a>
                                </li>
                            @endif
                                <?php
                            if ($role == 'dealer' or $role == 'Dealer'){
                                ?>
                            <li class="nav-item">
                                <a class="nav-link {{ (old('tabuser') ?? session('tabuser')) == 'email-preferences-tab' ? 'active' : '' }}"
                                   id="email-preferences-tab" data-toggle="tab" data-tab-group="tabuser"
                                   href="#email-preferences" role="tab"
                                   aria-controls="email-preferences" aria-selected="false">Email Preferences</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ (old('tabuser') ?? session('tabuser')) == 'purchaseplan-tab' ? 'active' : '' }}"
                                   id="purchaseplan-tab" data-toggle="tab" data-tab-group="tabuser" href="#purchaseplan"
                                   role="tab"
                                   aria-controls="purchaseplan" aria-selected="false">Purchase Plan</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ (old('tabuser') ?? session('tabuser')) == 'credits-tab' ? 'active' : '' }}"
                                   id="credits-tab" data-toggle="tab" data-tab-group="tabuser" href="#credits"
                                   role="tab"
                                   aria-controls="credits" aria-selected="false">Credits</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (old('tabuser') ?? session('tabuser')) == 'email-logs-tab' ? 'active' : '' }}"
                                   id="email-logs-tab" data-toggle="tab" data-tab-group="tabuser" href="#email-logs"
                                   role="tab"
                                   aria-controls="email-logs" aria-selected="false">Email Logs</a>
                            </li>


                            <li class="nav-item">
                                <a class="nav-link {{ (old('tabuser') ?? session('tabuser')) == 'agreement-tab' ? 'active' : '' }}"
                                   id="agreement-tab" data-toggle="tab" data-tab-group="tabuser" href="#agreement"
                                   role="tab"
                                   aria-controls="agreement" aria-selected="false">{{$product_name}} Agreement</a>
                            </li>

                            <!--                                <li class="nav-item">
                                                                <a class="nav-link" id="xero-tab" data-toggle="tab" href="#xero" role="tab"
                                                                   aria-controls="xero" aria-selected="false">Xero</a>
                                                            </li>-->
                                <?php
                            }
                                ?>
                             @if($prospectivedealer)
                            {{--@if(@$prospectivedealer)--}}
                           {{-- @if($role == 'Prospective Dealer')--}}
                                <li class="nav-item">
                                    <a class="nav-link" id="prospective-tab" data-toggle="tab" data-tab-group="tabuser"
                                       href="#prospective" role="tab"
                                       aria-controls="home" aria-selected="true">Dealership
                                        Form</a>
                                </li>
                            @endif
                            {{--@endif--}}

                            @if((\Illuminate\Support\Facades\Auth::user()->hasRole('SuperAdmin') || \Illuminate\Support\Facades\Auth::user()->hasRole('master')) && $role != "SuperAdmin"  && $role != "master"  && stripos("admin",$user_type) !== false)

                                <li class="nav-item">
                                    <a class="nav-link {{ (old('tabuser') ?? session('tabuser')) == 'assigndealers-tab' ? 'active' : '' }}"
                                       id="assigndealers-tab" data-toggle="tab" data-tab-group="tabuser"
                                       href="#assigndealers"
                                       role="tab"
                                       aria-controls="assigndealers" aria-selected="false">Assign Dealers</a>
                                </li>

                            @endif

                        @endif

                        <li class="nav-item back">
                            @if(@$_GET['page'] == "dealer")
                                <button type="button" class="btn btn-primary back_button btn-main black-btn"
                                        onclick="location.href='{{ route('users.dealers') }}'">Users
                                </button>
                            @else
                                <button type="button" class="btn btn-primary back_button btn-main black-btn"
                                        onclick="location.href='{{ route('users.index') }}'">Users
                                </button>
                            @endif
                        </li>

                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content" id="myTabContent">
                        <div
                                class="tab-pane fade {{ (old('tabuser') ?? session('tabuser')) == 'home-tab' ? 'active' : '' }}"
                                id="home" role="tabpanel" aria-labelledby="home-tab">
                            {!! Form::model($user, ['route' => ['users.update', $user->id], 'method'=>'PATCH', 'id' => 'user-edit-form']) !!}
                            <?php
                            $isAdmin = 6;
                            if ($_GET[ 'page' ] == 'admin') {
                                $isAdmin = 12;
                            } else if ($_GET[ 'page' ] == 'dealer') {
                                $isAdmin = 6;
                            }

                            ?>
                            <div class="row">
                                <div class="col-md-{{ $isAdmin }}">
                                    <div class="row">
                                        @if ($isAdmin == 6)
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="name"><strong>Alias</strong></label>
                                                    {!! Form::text('name', null, [
                                                        'placeholder' => 'Alias',
                                                        'class' => 'form-control',
                                                        'id' => 'name',
                                                        'required' => true
                                                    ]) !!}
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="business_name"><strong>Business Name</strong></label>
                                                    {!! Form::text('business_name', null, [
                                                        'placeholder' => 'Business Name',
                                                        'class' => 'form-control',
                                                        'id' => 'business_name',
                                                        'required' => true
                                                    ]) !!}
                                                </div>
                                            </div>

                                            {{-- ✅ NEW: Business Licence --}}
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="business_licence"><strong>Business Licence</strong></label>
                                                    {!! Form::text('business_licence', null, [
                                                        'placeholder' => 'Business Licence',
                                                        'class' => 'form-control',
                                                        'id' => 'business_licence'
                                                    ]) !!}
                                                </div>
                                            </div>
                                        @endif

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="first_name"><strong>First Name</strong></label>
                                                {!! Form::text('first_name', null, [
                                                    'placeholder' => 'First Name',
                                                    'class' => 'form-control',
                                                    'id' => 'first_name',
                                                    'required' => true
                                                ]) !!}
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="last_name"><strong>Last Name</strong></label>
                                                {!! Form::text('last_name', null, [
                                                    'placeholder' => 'Last Name',
                                                    'class' => 'form-control',
                                                    'id' => 'last_name',
                                                    'required' => true
                                                ]) !!}
                                            </div>
                                        </div>

                                        {{-- ✅ NEW: DOB --}}
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="dob"><strong>Date of Birth</strong></label>
                                                {!! Form::date('dob', null, [
                                                    'class' => 'form-control',
                                                    'id' => 'dob'
                                                ]) !!}
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="email"><strong>Email</strong></label>
                                                {!! Form::text('email', null, array('placeholder' => 'Email','class' => 'form-control', 'id'=>'email','readonly')) !!}
                                            </div>
                                        </div>
                                        <div class="col-md-12">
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
                                                    <ul id="d1" class="list-group">
                                                        <li class="list-group-item list-group-item-success">Password
                                                            Conditions
                                                        </li>
                                                        <li class="list-group-item" id=d12>
                                                                 <span class='glyphicon glyphicon-remove'
                                                                       aria-hidden='true'></span> 1 uppercase
                                                            character (min)
                                                        </li>
                                                        <li class="list-group-item" id=d13>
                                                                 <span class='glyphicon glyphicon-remove'
                                                                       aria-hidden='true'></span> 1 lowercase
                                                            character (min)
                                                        </li>
                                                        <li class="list-group-item" id=d14>
                                                                 <span class='glyphicon glyphicon-remove'
                                                                       aria-hidden='true'></span> 1 special
                                                            character (min)
                                                        </li>
                                                        <li class="list-group-item" id=d15>
                                                                 <span class='glyphicon glyphicon-remove'
                                                                       aria-hidden='true'></span> 1 numeric
                                                            character (min)
                                                        </li>
                                                        <li class="list-group-item" id=d16>
                                                                 <span class='glyphicon glyphicon-remove'
                                                                       aria-hidden='true'></span> 8 Characters
                                                            (min)
                                                        </li>
                                                        <li class="list-group-item" id=d17>
                                                                 <span class='glyphicon glyphicon-remove'
                                                                       aria-hidden='true'></span> Spaces are not
                                                            allowed
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        @if($user['parent_company'] == 0)
                                            @if($isAdmin == 6)
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="address">Address[1]</label>
                                                        <input type="text" class="form-control" id="address"
                                                               placeholder="Area, Building"
                                                               name="address" value="{{ $user['address'] }}" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="city">City</label>
                                                        <input type="text" name="city" id="city" class="form-control"
                                                               value="{{ $user['city'] }}" required>
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="state">State</label>
                                                    <input type="text" name="state" id="state" class="form-control"
                                                           value="{{ $user['state'] }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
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
                                            </div>
                                            @if($isAdmin == 6)
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="inputZip">Zip</label>
                                                        <input type="text" class="form-control" id="inputZip" name="zip"
                                                               value="{{ $user['zip'] }}"
                                                               placeholder="Zip" required>
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="phone">Phone</label>
                                                    <input type="text" class="form-control" id="phone"
                                                           placeholder="Phone"
                                                           name="phone"
                                                           value="{{ $user['phone'] }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="roles"><strong>Role</strong></label>
                                                    {!! Form::select('roles[]', $roles, $userRole, array('class' => 'form-control', 'id' => 'roles')) !!}
                                                </div>
                                            </div>




                                            @if($isAdmin == 6)

                                                <div class="col-md-12"
                                                     style="{{ ($isAdmin == 12) ? 'display:none' : 'display:block' }}">
                                                    <div class="form-group">
                                                        <label for="roles"><strong>Latitude</strong></label>
                                                        <input type="text" class="form-control" id="lattitude"
                                                               placeholder="Lattitude"
                                                               name="lattitude"
                                                               value="{{ $user['lattitude'] }}" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                    </div>
                                                </div>
                                                <div class="col-md-12"
                                                     style="{{ ($isAdmin == 12) ? 'display:none' : 'display:block' }}">
                                                    <div class="form-group">
                                                        <label for="roles"><strong>Longitude</strong></label>
                                                        <input type="text" class="form-control" id="longitude"
                                                               placeholder="Longitude"
                                                               name="longitude"
                                                               value="{{ $user['longitude'] }}" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                    </div>
                                                </div>
                                                @endif

                                    </div>
                                </div>
                                @if($isAdmin == 6)
                                    <div class="col-md-6">
                                        <div class="row">
                                            @if($user['parent_company'] == 0)


                                                {{-- Boat Base Percentage --}}

                                                @php
                                                    // Get existing boat base percentage data (stored as JSON in the database)
                                                    $product_base_percentage = $user->product_base_percentage ?? [];

                                                    $product_base_retail_percentage = $user->product_base_retail_percentage ?? [];
                                                     $product_engine_percentage = $user->product_engine_percentage ?? [];
                                                     $product_engine_retail_percentage = $user->product_engine_retail_percentage ?? [];
                                                     $product_percentage = $user->product_percentage ?? [];

                                                     $product_retail_percentage = $user->product_retail_percentage ?? [];

                                                     $part_dealer_percentage = @$user->part_dealer_percentage ?? [];

                                                     $part_retail_percentage = @$user->part_retail_percentage ?? [];

                                                     $warranty_part_percentage = $user->warranty_part_percentage ?? [];

                                                     $hourly_rate = $user->hourly_rate ?? [];
                                                @endphp

                                                @if(count($boats) > 0)
                                                    <div class="col-md-12">
                                                        <label for="percentage"><strong>{{$product_name}} Base
                                                                Percentage</strong></label>
                                                        <div class="row">

                                                            @foreach($boats as $key => $boat)

                                                                @if(isset($userboats) && in_array($boat->id,$userboats))
                                                                    <div class="col-md-3">
                                                                        {{$boat->name}}
                                                                        <input type="number" min="0" step="0.01"
                                                                               class="form-control"

                                                                               value="{{ old('product_base_percentage.' . $boat->id, $product_base_percentage[$boat->id] ?? 0) }}"
                                                                               name="product_base_percentage[{{$boat->id}}]"
                                                                               id="product_base_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                                    </div>
                                                                @endif
                                                            @endforeach


                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <label for="percentage"><strong>{{$product_name}} Base Retail
                                                                Percentage</strong></label>
                                                        <div class="row">

                                                            @foreach($boats as $key => $boat)
                                                                @if(isset($userboats) && in_array($boat->id,$userboats))
                                                                    <div class="col-md-3">
                                                                        {{$boat->name}}
                                                                        <input type="number" min="0" step="0.01"
                                                                               class="form-control"

                                                                               value="{{ old('product_base_retail_percentage.' . $boat->id, $product_base_retail_percentage[$boat->id] ?? 0) }}"
                                                                               name="product_base_retail_percentage[{{$boat->id}}]"
                                                                               id="product_base_retail_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                                    </div>
                                                                @endif
                                                            @endforeach


                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <label for="percentage"><strong>{{$product_name}}
                                                                Engine {{ $orgsettings->dealers ?? 'Dealer' }}
                                                                Percentage</strong></label>
                                                        <div class="row">

                                                            @foreach($boats as $key => $boat)
                                                                @if(isset($userboats) && in_array($boat->id,$userboats))
                                                                    <div class="col-md-3">
                                                                        {{$boat->name}}
                                                                        <input type="number" min="0" step="0.01"
                                                                               class="form-control"

                                                                               value="{{ old('product_engine_percentage.' . $boat->id, $product_engine_percentage[$boat->id] ?? 0) }}"
                                                                               name="product_engine_percentage[{{$boat->id}}]"
                                                                               id="product_engine_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                                    </div>
                                                                @endif
                                                            @endforeach


                                                        </div>
                                                    </div>


                                                    <div class="col-md-12">
                                                        <label for="percentage"><strong>{{$product_name}} Engine Retail
                                                                Percentage</strong></label>
                                                        <div class="row">

                                                            @foreach($boats as $key => $boat)
                                                                @if(isset($userboats) && in_array($boat->id,$userboats))
                                                                    <div class="col-md-3">
                                                                        {{$boat->name}}
                                                                        <input type="number" min="0" step="0.01"
                                                                               class="form-control"

                                                                               value="{{ old('product_engine_retail_percentage.' . $boat->id, $product_engine_retail_percentage[$boat->id] ?? 0) }}"
                                                                               name="product_engine_retail_percentage[{{$boat->id}}]"
                                                                               id="product_engine_retail_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                                    </div>
                                                                @endif
                                                            @endforeach


                                                        </div>
                                                    </div>


                                                    <div class="col-md-12">
                                                        <label
                                                                for="percentage"><strong>{{$product_name}} {{ $orgsettings->dealers ?? 'Dealer' }}
                                                                Percentage</strong></label>
                                                        <div class="row">

                                                            @foreach($boats as $key => $boat)
                                                                @if(isset($userboats) && in_array($boat->id,$userboats))
                                                                    <div class="col-md-3">
                                                                        {{$boat->name}}
                                                                        <input type="number" min="0" step="0.01"
                                                                               class="form-control"

                                                                               value="{{ old('product_percentage.' . $boat->id, $product_percentage[$boat->id] ?? 0) }}"
                                                                               name="product_percentage[{{$boat->id}}]"
                                                                               id="product_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                                    </div>
                                                                @endif
                                                            @endforeach


                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <label for="percentage"><strong>{{$product_name}} Retail
                                                                Percentage</strong></label>
                                                        <div class="row">

                                                            @foreach($boats as $key => $boat)
                                                                @if(isset($userboats) && in_array($boat->id,$userboats))
                                                                    <div class="col-md-3">
                                                                        {{$boat->name}}
                                                                        <input type="number" min="0" step="0.01"
                                                                               class="form-control"

                                                                               value="{{ old('product_retail_percentage.' . $boat->id, $product_retail_percentage[$boat->id] ?? 0) }}"
                                                                               name="product_retail_percentage[{{$boat->id}}]"
                                                                               id="product_retail_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                                    </div>
                                                                @endif
                                                            @endforeach


                                                        </div>
                                                    </div>

                                                @endif

                                                @if(count($parts) > 0)

                                                    <div class="col-md-12">
                                                        <label
                                                                for="percentage"><strong>{{ $orgsettings->part ?? 'Part' }} {{ $orgsettings->dealers ?? 'Dealer' }}
                                                                Percentage</strong></label>
                                                        <div class="row">

                                                            @foreach($parts as $key => $boat)
                                                                @if(isset($userparts) && in_array($boat->id,$userparts))
                                                                    <div class="col-md-3">
                                                                        {{$boat->name}}
                                                                        <input type="number" min="0" step="0.01"
                                                                               class="form-control"

                                                                               value="{{ old('part_dealer_percentage.' . $boat->id, $part_dealer_percentage[$boat->id] ?? 0) }}"
                                                                               name="part_dealer_percentage[{{$boat->id}}]"
                                                                               id="part_dealer_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                                    </div>
                                                                @endif
                                                            @endforeach


                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <label for="percentage"><strong>Part Retail Percentage</strong></label>
                                                        <div class="row">

                                                            @foreach($parts as $key => $boat)
                                                                @if(isset($userparts) && in_array($boat->id,$userparts))
                                                                    <div class="col-md-3">
                                                                        {{$boat->name}}
                                                                        <input type="number" min="0" step="0.01"
                                                                               class="form-control"

                                                                               value="{{ old('part_retail_percentage.' . $boat->id, $part_retail_percentage[$boat->id] ?? 0) }}"
                                                                               name="part_retail_percentage[{{$boat->id}}]"
                                                                               id="part_retail_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                                    </div>
                                                                @endif
                                                            @endforeach


                                                        </div>
                                                    </div>


                                                    <div class="col-md-12">
                                                        <label for="percentage"><strong>Warranty Part
                                                                Percentage</strong></label>
                                                        <div class="row">

                                                            @foreach($boats as $key => $boat)
                                                                @if(isset($userwarranty) && in_array($boat->name,$userwarranty))
                                                                    <div class="col-md-3">
                                                                        {{$boat->name}}
                                                                        <input type="number" min="0" step="0.01"
                                                                               class="form-control"

                                                                               value="{{ old('warranty_part_percentage.' . $boat->id, $warranty_part_percentage[$boat->id] ?? 0) }}"
                                                                               name="warranty_part_percentage[{{$boat->id}}]"
                                                                               id="warranty_part_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                                    </div>
                                                                @endif
                                                            @endforeach


                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <label for="percentage"><strong>Hourly Rate</strong></label>
                                                        <div class="row">

                                                            @foreach($boats as $key => $boat)
                                                                @if(isset($userwarranty) && in_array($boat->name,$userwarranty))
                                                                    <div class="col-md-3">
                                                                        {{$boat->name}}
                                                                        <input type="number" min="0" step="0.01"
                                                                               class="form-control"

                                                                               value="{{ old('hourly_rate.' . $boat->id, $hourly_rate[$boat->id] ?? 0) }}"
                                                                               name="hourly_rate[{{$boat->id}}]"
                                                                               id="hourly_rate[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                                    </div>
                                                                @endif
                                                            @endforeach


                                                        </div>
                                                    </div>

                                                @endif
                                            @endif
                                        </div>
                                        <br/>
                                        <div class="row">

                                            <br/>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <strong>Floorplan Finance</strong>
                                                    <div class="row">
                                                        <div class='col-sm-6'>
                                                            Floorplan Finance Facility Required
                                                            <input type="number" min="0" step="0.01"
                                                                   class="form-control"
                                                                   placeholder="Floor Finance"
                                                                   value="{{ $user['floor_finance'] }}"
                                                                   name="floor_finance"
                                                                   id="floor_finance" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <strong>Modules</strong>
                                                    <div class="row">
                                                        {{-- Modules ffff--}}
                                                        <div class='col-sm-2'>
                                                            <p>{{$product_name}}</p>
                                                            <div class="form-check">
                                                                <input type="checkbox"
                                                                       class="form-check-input select-all"
                                                                       data-target="boats" id="select_all_boats">
                                                                <label class="form-check-label"
                                                                       for="select_all_boats"><strong>Select
                                                                        All</strong></label>
                                                            </div>
                                                            @foreach($boats as $boat)
                                                                <div class="form-check">
                                                                    <input class="form-check-input boats"
                                                                           type="checkbox"
                                                                           value="{{ $boat->id }}"
                                                                           id="boats_{{$boat->id}}"
                                                                           name="boats[]"
                                                                           @if(is_array($userboats) && in_array($boat->id, $userboats)) checked @endif>
                                                                    <label class="form-check-label"
                                                                           for="boats_{{$boat->id}}">
                                                                        {{ str_replace('Boats','',$boat->name) }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>

                                                        {{-- Libraries --}}
                                                        <div class='col-sm-2'>
                                                            <p>Libraries</p>
                                                            <div class="form-check">
                                                                <input type="checkbox"
                                                                       class="form-check-input select-all"
                                                                       data-target="libraries"
                                                                       id="select_all_libraries">
                                                                <label class="form-check-label"
                                                                       for="select_all_libraries"><strong>Select
                                                                        All</strong></label>
                                                            </div>
                                                            @foreach($libraries as $boat)
                                                                <div class="form-check">
                                                                    <input class="form-check-input libraries"
                                                                           type="checkbox"
                                                                           value="{{ $boat->id }}"
                                                                           id="libraries_{{$boat->id}}"
                                                                           name="libraries[]"
                                                                           @if(is_array($userlibraries) && in_array($boat->id, $userlibraries)) checked @endif>
                                                                    <label class="form-check-label"
                                                                           for="libraries_{{$boat->id}}">
                                                                        {{ $boat->name }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>

                                                        {{-- Parts --}}
                                                        <div class='col-sm-2'>
                                                            <p>Parts</p>
                                                            <div class="form-check">
                                                                <input type="checkbox"
                                                                       class="form-check-input select-all"
                                                                       data-target="parts" id="select_all_parts">
                                                                <label class="form-check-label"
                                                                       for="select_all_parts"><strong>Select
                                                                        All</strong></label>
                                                            </div>
                                                            @foreach($parts as $boat)
                                                                <div class="form-check">
                                                                    <input class="form-check-input parts"
                                                                           type="checkbox"
                                                                           value="{{ $boat->id }}"
                                                                           id="parts_{{$boat->id}}"
                                                                           name="parts[]"
                                                                           @if(is_array($userparts) && in_array($boat->id, $userparts)) checked @endif>
                                                                    <label class="form-check-label"
                                                                           for="parts_{{$boat->id}}">
                                                                        {{ $boat->name }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>

                                                        {{-- News --}}
                                                        <div class='col-sm-2'>
                                                            <p>News</p>
                                                            <div class="form-check">
                                                                <input type="checkbox"
                                                                       class="form-check-input select-all"
                                                                       data-target="news" id="select_all_news">
                                                                <label class="form-check-label"
                                                                       for="select_all_news"><strong>Select All</strong></label>
                                                            </div>
                                                            @foreach($news as $boat)
                                                                <div class="form-check">
                                                                    <input class="form-check-input news" type="checkbox"
                                                                           value="{{ $boat->id }}"
                                                                           id="news_{{$boat->id}}"
                                                                           name="news[]"
                                                                           @if((is_array(old('news')) && in_array($boat->id, old('news'))) || (is_array($userNews) && in_array($boat->id, $userNews))) checked @endif>
                                                                    <label class="form-check-label"
                                                                           for="news_{{$boat->id}}">
                                                                        {{ str_replace('Boats','',$boat->name) }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>

                                                        {{-- Warranty --}}
                                                        <div class='col-sm-2'>
                                                            <p>Warranty</p>
                                                            <div class="form-check">
                                                                <input type="checkbox"
                                                                       class="form-check-input select-all"
                                                                       data-target="warranty" id="select_all_warranty">
                                                                <label class="form-check-label"
                                                                       for="select_all_warranty"><strong>Select
                                                                        All</strong></label>
                                                            </div>
                                                            @foreach($boats as $boat)
                                                                <div class="form-check">
                                                                    <input class="form-check-input warranty"
                                                                           type="checkbox"
                                                                           value="{{ $boat->name }}"
                                                                           id="warranty_{{$boat->id}}"
                                                                           name="warranty[]"
                                                                           @if(is_array($userwarranty) && in_array($boat->name, $userwarranty)) checked @endif>
                                                                    <label class="form-check-label"
                                                                           for="warranty_{{$boat->id}}">
                                                                        {{ str_replace('Boats','',$boat->name) }}
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                        @endif

                                        @endif



                            </div>


                            @if($isAdmin == 12 && stripos(@$role,'admin') !== false)
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <strong>Modules</strong>
                                        <div class="row">

                                            {{-- Modules --}}
                                            @if(count($boats) > 0)
                                                <div class='col-sm-1'>
                                                    <p>{{$product_name}}</p>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input select-all"
                                                               data-target="boats" id="select_all_boats">
                                                        <label class="form-check-label" for="select_all_boats"><strong>Select
                                                                All</strong></label>
                                                    </div>
                                                    @foreach($boats as $boat)
                                                        <div class="form-check">
                                                            <input class="form-check-input boats" type="checkbox"
                                                                   value="{{ $boat->id }}"
                                                                   id="boats_{{$boat->id}}"
                                                                   name="boats[]"
                                                                   @if(is_array($userboats) && in_array($boat->id, $userboats)) checked @endif >
                                                            <label class="form-check-label" for="boats_{{$boat->id}}">
                                                                {{ str_replace('Boats','',$boat->name) }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif

                                            {{-- Libraries --}}
                                            @if(count($libraries) > 0)
                                                <div class='col-sm-1'>
                                                    <p>Libraries</p>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input select-all"
                                                               data-target="libraries" id="select_all_libraries">
                                                        <label class="form-check-label"
                                                               for="select_all_libraries"><strong>Select
                                                                All</strong></label>
                                                    </div>
                                                    @foreach($libraries as $boat)
                                                        <div class="form-check">
                                                            <input class="form-check-input libraries" type="checkbox"
                                                                   value="{{ $boat->id }}"
                                                                   id="libraries_{{$boat->id}}"
                                                                   name="libraries[]"
                                                                   @if(is_array($userlibraries) && in_array($boat->id, $userlibraries)) checked @endif >
                                                            <label class="form-check-label"
                                                                   for="libraries_{{$boat->id}}">
                                                                {{ $boat->name }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif

                                            {{-- Parts --}}
                                            @if(count($parts) > 0)
                                                <div class='col-sm-1'>
                                                    <p>Parts</p>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input select-all"
                                                               data-target="parts" id="select_all_parts">
                                                        <label class="form-check-label" for="select_all_parts"><strong>Select
                                                                All</strong></label>
                                                    </div>
                                                    @foreach($parts as $boat)
                                                        <div class="form-check">
                                                            <input class="form-check-input parts" type="checkbox"
                                                                   value="{{ $boat->id }}"
                                                                   id="parts_{{$boat->id}}"
                                                                   name="parts[]"
                                                                   @if(is_array($userparts) && in_array($boat->id, $userparts)) checked @endif >
                                                            <label class="form-check-label" for="parts_{{$boat->id}}">
                                                                {{ $boat->name }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif

                                            {{-- News --}}
                                            @if(count($news) > 0)
                                                <div class='col-sm-1'>
                                                    <p>News</p>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input select-all"
                                                               data-target="news" id="select_all_news">
                                                        <label class="form-check-label" for="select_all_news"><strong>Select
                                                                All</strong></label>
                                                    </div>
                                                    @foreach($news as $boat)
                                                        <div class="form-check">
                                                            <input class="form-check-input news" type="checkbox"
                                                                   value="{{ $boat->id }}"
                                                                   id="news_{{$boat->id}}"
                                                                   name="news[]"
                                                                   @if((is_array(old('news')) && in_array($boat->id, old('news'))) || (is_array($userNews) && in_array($boat->id, $userNews))) checked @endif>
                                                            <label class="form-check-label" for="news_{{$boat->id}}">
                                                                {{ str_replace('Boats','',$boat->name) }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif

                                            {{-- Warranty --}}
                                            @if(count($boats) > 0)
                                                <div class='col-sm-1'>
                                                    <p>Warranty</p>
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input select-all"
                                                               data-target="warranty" id="select_all_warranty">
                                                        <label class="form-check-label"
                                                               for="select_all_warranty"><strong>Select
                                                                All</strong></label>
                                                    </div>
                                                    @foreach($boats as $boat)
                                                        <div class="form-check">
                                                            <input class="form-check-input warranty" type="checkbox"
                                                                   value="{{ $boat->name }}"
                                                                   id="warranty_{{$boat->id}}"
                                                                   name="warranty[]"
                                                                   @if(is_array($userwarranty) && in_array($boat->name, $userwarranty)) checked @endif >
                                                            <label class="form-check-label"
                                                                   for="warranty_{{$boat->id}}">
                                                                {{ str_replace('Boats','',$boat->name) }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif

                                        </div>
                                    </div>
                                </div>
                                <br/><br/>
                            @endif
                            <input type="hidden" name="pc" id="pc" value="<?php echo $user[ 'parent_company' ]; ?>">

                            <input type="hidden" name="onpage" id="onpage" value="<?php echo @$_GET['page']; ?>">
                            <br>
                            <div class="form-group text-center">
                                <button name="redirect" type="submit" class="btn green-btn" value="off">Submit
                                </button>
                                <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and
                                    Close
                                </button>
                                @if(@$_GET['page'] == "dealer")

                                    <a class="btn red-btn" href="{{ route('users.dealers') }}">Cancel</a>
                                @else
                                    <a class="btn red-btn" href="{{ route('users.index') }}">Cancel</a>
                                @endif

                            </div>
                            {!! Form::close() !!}


                        </div>

                        @if($user['parent_company'] == 0)
                            <div
                                    class="tab-pane fade {{ (old('tabuser') ?? session('tabuser')) == 'schedule-tab' ? 'active' : '' }}"
                                    id="schedule" role="tabpanel" aria-labelledby="schedule-tab">
                                <div class="row" id="addresscolumns">
                                    <div class="column">
                                        <div class="card text-center">
                                            <a type="button" class="btn-info btn-sm" id="add-item" data-item-id="0"
                                               title="Add New"><i
                                                        class="fa fa-fw fa-plus"></i></a><br>
                                            <p>Add New Address</p>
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
                                                <b>Address : </b><span
                                                        id="address"><?php echo $row->address; ?></span><br>
                                                <b>Phone number: </b> <span id="phone"><?php echo $row->phone; ?></span><br>
                                                <b>Zip : </b><span id="zip"><?php echo $row->zip; ?></span><br>
                                                <b>City : </b><span id="city"><?php echo $row->city; ?></span><br>
                                                <b>State : </b><span id="state"><?php echo $row->state; ?></span><br>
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
                                                    <a href="" id="delete-item">Delete</a>
                                                    <i class="fas fa-ellipsis-v"></i>
                                                        <?php if ($row->default == '0') { ?>
                                                    <a href="#"
                                                       name="default" id="default">Make as default</a>
                                                    <?php } ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>
                                </div>

                            </div>

                            <div
                                    class="tab-pane fade {{ (old('tabuser') ?? session('tabuser')) == 'email-preferences-tab' ? 'active' : '' }}"
                                    id="email-preferences" role="tabpanel"
                                    aria-labelledby="email-preferences-tab">
                                <div id="alert_box" class="alert alert-success alert-dismissible fade show" role="alert"
                                     style="display: none"></div>


                                <div><input type="checkbox" id="sentemailcheck"
                                            @if($user->send_email == 1) checked @endif> <b>Send Email</b></div>
                                <br/>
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

                                {{--                            <form id="preference_form" action="" type="post" onsubmit="return stopRefresh(event)">--}}
                                {{--                                <input type="hidden" value="{{ $user->id }}" name="user_id">--}}
                                {{--                                <div class="form-group">--}}
                                {{--                                    <label for="boat">Boat Orders</label>--}}
                                {{--                                    <input type="email" class="form-control" id="boat" autocomplete="off"--}}
                                {{--                                           pattern="/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/"--}}
                                {{--                                           multiple value="<?php echo implode(', ', $boats)?>">--}}
                                {{--                                </div>--}}
                                {{--                                <div class="form-group">--}}
                                {{--                                    <label for="part">Part Orders</label>--}}
                                {{--                                    <input type="email" class="form-control" id="part" autocomplete="off"--}}
                                {{--                                           pattern="/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/"--}}
                                {{--                                           multiple value="{{ implode(', ', $parts) }}">--}}
                                {{--                                </div>--}}
                                {{--                                <div class="form-group">--}}
                                {{--                                    <label for="warranty">Warranty</label>--}}
                                {{--                                    <input type="email" class="form-control" id="warranty" autocomplete="off"--}}
                                {{--                                           pattern="/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/"--}}
                                {{--                                           multiple value="{{ implode(', ', $warranty) }}">--}}
                                {{--                                </div>--}}
                                {{--                                <button type="submit" class="btn btn-primary" id="preference_click">Submit</button>--}}
                                {{--                            </form>--}}

                                <strong>{{$product_name}} Order</strong>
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

                            <div
                                    class="tab-pane fade {{ (old('tabuser') ?? session('tabuser')) == 'purchaseplan-tab' ? 'active' : '' }}"
                                    id="purchaseplan" role="tabpanel"
                                    aria-labelledby="purchaseplan-tab">

                                {!! Form::model($user, ['route' => ['users.update-purchaseplan', $user->id], 'method'=>'POST']) !!}
                                <div class="form-group">
                                    <label for="brand">Select Brand</label>
                                    <select id="brandboats" class="form-control" name="brandboats">

                                        <option value="">Select Brand</option>
                                            <?php if (count($userboatsnew) > 0){ ?>
                                        @foreach ($userboatsnew as $key => $boats)
                                            <option value="{{$boats->id}}">
                                                {{$boats->name}}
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
                                        {{--<option value="2023">2023-24</option>--}}

                                        @foreach ($years as $yr)
                                            <option value="{{ $yr }}">{{ $yr }}-{{ $yr + 1 }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <br/> <input type="hidden" value="{{ $user->id }}" name="user_id">
                                <input type="hidden" value="adminsubmit" name="submitfrom">
                                <div id="purchaseplantable"></div>

                                <br/>
                                <button type="submit" class="btn green-btn">Submit</button>
                                {!! Form::close() !!}

                            </div>

                            <div
                                    class="tab-pane fade {{ (old('tabuser') ?? session('tabuser')) == 'credits-tab' ? 'active' : '' }}"
                                    id="credits" role="tabpanel" aria-labelledby="credits-tab">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <label for="from_date"><strong>From Date:</strong></label>
                                        <input type="date" id="from_date" class="form-control">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="to_date"><strong>To Date:</strong></label>
                                        <input type="date" id="to_date" class="form-control">
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button class="btn green-btn" id="export_pdf_btn">
                                            <i class="fas fa-file-pdf "></i> Export PDF
                                        </button>
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <button class="btn green-btn" id="export_all_btn">
                                            <i class="fas fa-file-pdf"></i> Export All
                                        </button>
                                    </div>

                                    <!-- NEW BUTTON -->
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button class="btn green-btn" id="send_email_btn">
                                            <i class="fas fa-envelope"></i> Send Email
                                        </button>
                                    </div>
                                </div>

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
                                            <span>
                ({{ $usdCreditCount }} items) — ${{ number_format($usdCreditAmount, 2)}}

            </span>
                                        @endif @if($audCreditCount > 0)
                                            <span>
               ({{ $audCreditCount }} items) — ${{ number_format($audCreditAmount, 2)}}
            </span>
                                        @endif
                                    </h3>
                                    <span id="total_credit" style="display: none;">{{$total_usdcredit}}</span>


                                    {{-- Credits --}}
                                    {{--  <div id="usd_credit_wrapper" style="display: {{ $displayusd }};">
                                          <strong>USD Credit:</strong>
                                          <span style="font-size: 14px; color: #555;">({{ $usdCreditCount }} items — ${{ number_format($usdCreditAmount, 2) }}</span>
                                      </div>

                                      <div id="aud_credit_wrapper" style="display: {{ $displayaud }};">
                                          <strong>AUD Credit:</strong>
                                          <span style="font-size: 14px; color: #555;">({{ $audCreditCount }} items — ${{ number_format($audCreditAmount, 2) }})</span>
                                      </div>--}}


                                    <span id="total_usdcredit" style="display: none">{{ $total_usdcredit }}</span>

                                    <span id="total_audcredit" style="display: none">{{ $total_audcredit }}</span>


                                    <div class="float-rgt">

                                        <button class="btn green-btn" href="#"
                                                id="add_new_credit">Add Credit
                                        </button>
                                        <button class="btn red-btn" href="#"
                                                id="remove_credit">Remove Credit
                                        </button>
                                    </div>
                                    <div class="table-responsive">

                                        <br>
                                        <table class="table table-on-create" id="credit-table">
                                            <thead class="thead-dark table-bordered">
                                            <tr class="">

                                                <th width="3%">ID</th>
                                                <th width="10%">Date</th>
                                                <th width="20%">Description</th>

                                                <th width="20%">Source</th>
                                                <th width="20%">Amount</th>
                                                <th width="10%">Currency</th>
                                                <th width="5%">Action</th>

                                            </tr>
                                            </thead>
                                                <?php $count = 1; ?>

                                            @foreach($credits as $value => $option)
                                                {{--  {{ dump($data[$value]) }}--}}
                                                <tr class="data-row" id="tr_{{$count}}">
                                                        <?php //dd($data); ?>

                                                    <td class="c">{{ $count }}</td>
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
                                                    <td class="c_currency">{{strtoupper($option->currency)}}</td>
                                                    <td><a id="edit-credit-show" href="javascript:;"
                                                           data-item-id="{{$option->id}}" title="Edit"><i
                                                                    class="fas fa-edit"></i></a>
                                                        @if(count($transactions) == 0)
                                                            <a title="Delete" href="javascript:;"
                                                               onclick="return  deleteCreditsRow($(this))"
                                                               id="credits-delete">
                                                                <i class="fas fa-trash"></i>
                                                            </a>

                                                        @endif
                                                    </td>
                                                        <?php $count++; ?>
                                                </tr>
                                            @endforeach

                                        </table>
                                    </div>


                                    @if(count($transactions) > 0 || count($refundtransactions) > 0)
                                        @if($totalTransactions > 0)
                                            <h3>
                                                Transactions
                                                @if(!empty($currencyText))
                                                    <span>
                ({{ $totalTransactions }} items) — {{ $currencyText }}
            </span>
                                                @endif
                                            </h3>
                                        @endif
                                        <table class="table" width="100%" id="transaction_details">
                                            <thead>
                                            <tr>
                                                <th scope="col">Date</th>
                                                <th scope="col">Description</th>
                                                <th scope="col">Payment Method</th>
                                                <th scope="col">Transaction ID</th>
                                                <th scope="col" class="text-right">Amount</th>
                                                <th scope="col">Currency</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach($transactions as $transaction)
                                                <tr id="trans{{$transaction->id}}">
                                                    <td>{{ date("Y-m-d H:i:s", strtotime($transaction->updated_at)) }}</td>

                                                    <td>
                                                        <a href="/part-admin-dashboard/{{$transaction->invoice_id}}/edit">PO{{$transaction->invoice_id}}</a>
                                                    </td>

                                                    <td>@if($transaction->payment_method == "add")
                                                            Credit Added
                                                        @else
                                                            {{$transaction->payment_method}}
                                                        @endif</td>
                                                    <td>{{$transaction->transaction_id}}</td>
                                                    <td class="text-right">
                                                        ${{ number_format((float)$transaction->amount, 2, '.', '') }}</td>
                                                    <td>{{strtoupper($transaction->currency)}}</td>
                                                </tr>
                                            @endforeach

                                            @foreach($refundtransactions as $transaction)
                                                <tr id="transrefund{{$transaction->id}}">
                                                    <td>{{ date("Y-m-d H:i:s", strtotime($transaction->updated_at)) }}</td>

                                                    <td>
                                                        <a href="/part-admin-dashboard/{{$transaction->invoice_id}}/edit">PO{{$transaction->order_id}}</a>
                                                    </td>
                                                    <td>@if($transaction->refund_type == "remove")
                                                            Credit Removed
                                                        @else
                                                            {{$transaction->refund_type}}
                                                        @endif</td>
                                                    <td>{{$transaction->refundtransaction_id}}</td>
                                                    <td class="text-right">
                                                        -${{ number_format((float)$transaction->amount, 2, '.', '') }}</td>
                                                    <td>{{strtoupper($transaction->currency)}}</td>
                                                </tr>
                                            @endforeach


                                            </tbody>
                                        </table>
                                    @endif
                                </div>

                                <div class="modal fade" id="add_credits" tabindex="-1" role="dialog"
                                     aria-labelledby="add_credits-label"
                                     aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="add_credits-label">Add Credits</h5>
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
                                                               for="modal-input-date">Date:</label>
                                                        <input class="form-control rounded-0"
                                                               name="credit-date"
                                                               id="credit-date" type="date"
                                                               value="<?php echo date('Y-m-d'); ?>"/>
                                                    </div><!-- /desc -->
                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Description:</label>
                                                        <textarea class="form-control rounded-0"
                                                                  name="credit-description"
                                                                  id="credit-description" rows="5"></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-date">Amount:</label>
                                                        <input class="form-control rounded-0"
                                                               name="credit-amount"
                                                               id="credit-amount" type="number" value="0.00"/>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="currency_invoice"
                                                               class="col-form-label">Currency</label>

                                                        <select class="form-control" id="currency_invoice"
                                                                name="currency_invoice" required="">
                                                            <option value=""></option>
                                                            <option value="usd">USD</option>
                                                            <option value="aud">AUD</option>

                                                        </select>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="modal_remove_credit"
                                                       id="modal_remove_credit">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn green-btn" id="credit-submit">
                                                    Submit
                                                </button>
                                                <button type="button" class="btn red-btn"
                                                        data-dismiss="modal">Close
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal fade" id="edit_credits" tabindex="-1" role="dialog"
                                     aria-labelledby="add_credits-label"
                                     aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="edit_credits-label">Edit Credits</h5>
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
                                                               for="modal-input-date">Date:</label>
                                                        <input class="form-control rounded-0"
                                                               name="modal_cdate"
                                                               id="modal_cdate" type="date"
                                                               value=""/>
                                                    </div><!-- /desc -->
                                                    <div class="form-group">
                                                        <label class="col-form-label"
                                                               for="modal-input-id">Description:</label>
                                                        <textarea class="form-control rounded-0"
                                                                  name="modal_cdesc"
                                                                  id="modal_cdesc" rows="5"></textarea>
                                                    </div>
                                                    <!--                                                    <div class="form-group">
                                                                                                            <label class="col-form-label"
                                                                                                                   for="modal-input-date">Amount:</label>
                                                                                                            <input class="form-control rounded-0"
                                                                                                                   name="modal_camt"
                                                                                                                   id="modal_camt" type="number" value="0.00" disabled/>
                                                                                                        </div>-->
                                                </div>
                                            </div>
                                            <input type="hidden" name="credit_id" id="credit_id" value=""/>
                                            <div class="modal-footer">
                                                <button type="button" class="btn green-btn" id="credit-edit-submit">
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
                                    class="tab-pane fade {{ (old('tabuser') ?? session('tabuser')) == 'xero-tab' ? 'active' : '' }}"
                                    id="xero" role="tabpanel" aria-labelledby="xero-tab">


                                <div id="xero_details" class="col-md-12">

                                    <h3>Xero Oraganisations</h3>

                                    {!! Form::model($user, ['route' => ['user.updatexerocontact', $user->id], 'method'=>'POST', 'id' => 'user-xero-form']) !!}
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name"><strong>Ride Australia Pty Ltd</strong></label>
                                                {!! Form::text('ride_australia', null, array('placeholder' => 'Ride Australia ID','class' => 'form-control', 'id' => 'ride_australia')) !!}
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name"><strong>Ride APAC Pty Ltd</strong></label>
                                                {!! Form::text('ride_apac', null, array('placeholder' => 'Ride APAC ID','class' => 'form-control', 'id' => 'ride_apac')) !!}
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name"><strong>Wake APAC Pty Ltd</strong></label>
                                                {!! Form::text('wake_apac', null, array('placeholder' => 'Wake APAC ID','class' => 'form-control', 'id' => 'wake_apac')) !!}
                                            </div>
                                        </div>


                                    </div>
                                    <br/>
                                    <button type="submit" class="btn green-btn" id="xero_save">Submit</button>
                                    {!! Form::close() !!}
                                </div>

                            </div>

                            <div
                                    class="tab-pane fade {{ (old('tabuser') ?? session('tabuser')) == 'assigndealers-tab' ? 'active' : '' }}"
                                    id="assigndealers" role="tabpanel"
                                    aria-labelledby="assigndealers-tab">

                                <div id="dealers_select" class="col-md-12">
                                    <form method="POST" action="{{ route('user.assigndealer')  }}"
                                          enctype="multipart/form-data" id="assign_module">
                                        <h3>Select {{ $orgsettings->dealers ?? 'Dealers' }}</h3> <input type="checkbox"
                                                                                                        name="checkAllassign"
                                                                                                        class="checkAllassign">
                                        Select All

                                        @csrf

                                        @method('POST')
                                        <div class="form-group">
                                            @foreach($users as $u)

                                                <div class="form-check" id="dealer-assign">
                                                    <input class="form-check-input assigncheck" type="checkbox"
                                                           value="{{$u->id }}" id="check_{{$u->id}}"
                                                           name="dealerslist[]" {{ isset($dealer_list) && is_array($dealer_list) && in_array($u->id,$dealer_list) ? "checked" : "" }}>
                                                    <label class="form-check-label" for="brand_name">{{ $u->id}}
                                                        - {{$u->name}}</label>&nbsp;
                                                </div>

                                            @endforeach
                                            <input type="hidden" id="assignuserid" name="assignuserid"
                                                   value="{{$user->id}}">

                                        </div>
                                        <br/><br/>
                                        <button name="redirect" type="submit" class="btn green-btn" value="off">Submit
                                        </button>
                                        <button name="redirect" type="submit" class="btn green-btn" value="on">Submit
                                            and Close
                                        </button>
                                        <a class="btn red-btn" href="{{ route('users.index') }}">Cancel</a>
                                    </form>
                                </div>

                            </div>

                        @endif
                        <div
                                class="tab-pane fade {{ (old('tabuser') ?? session('tabuser')) == 'email-logs-tab' ? 'active' : '' }}"
                                id="email-logs" role="tabpanel" aria-labelledby="email-logs-tab">
                            <div class="row" id="">
                                <div class="col-sm-2">&nbsp;</div>
                                <div class='col-sm-6'>
                                    <div class="form-group">
                                        <label for="name"><strong>Type</strong></label>
                                        <select name="filter_type" id="filter_type" class="form-control" required>
                                            <option value="">Select User</option>
                                            <option value="Boat">Boat</option>
                                            <option value="Part">Part</option>
                                            <option value="Warranty">Warranty</option>
                                        </select>
                                        </a>
                                    </div>

                                </div>
                                <div class='col-sm-2'>

                                    <button type="click" class="btn red-btn btn-sm-gap" id="cancel"
                                            data-value="<?php echo $user->id ?>">Reset
                                    </button>
                                </div>


                            </div>
                            <table class="table" id="user_table">
                                <thead class="thead-dark">
                                <tr>
                                    <th>Date</th>
                                    <th>Order ID</th>
                                    <th>Type</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                </tr>
                                </thead>
                                <tbody id="tbody">

                                @foreach(@$emailLogs as $value)
                                    <tr>
                                        <td width="9%">{{ @$value->created_at }}</td>
                                        <td width="5%">{{ @$value->type_id }}</td>
                                        <td width="5%">{{ ucfirst(@$value->type) }}</td>
                                        <td>

                                                @php
    $emails = json_decode($value->to, true); // decode into array
                                                if ( !is_array($emails)) {
                                                    $emails = []; // force empty array to avoid foreach error
                                                }
                                                @endphp
                                                   @foreach($emails as $email)
    <label class="badge badge-dark">{{ $email }}</label>&nbsp;
                                                @endforeach

                                        </td>
                                        <td>{{ @$value->subject }}</td>
                                        <td width="1%"><a href="#" data-toggle="modal"
                                                          data-target="#exampleModal_{{ @$value->id }}"><i
                                                        class="fas fa-envelope"></i></a></td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>

                        <div
                                class="tab-pane fade {{ (old('tabuser') ?? session('tabuser')) == 'agreement-tab' ? 'active' : '' }}"
                                id="agreement" role="tabpanel" aria-labelledby="agreement-tab">

                            <table id="productagreementsTable" class="table table-bordered table-striped">
                                <thead>

                                <tr>
                                    <th>Actions</th>
                                    <th>ID</th>
                                    <th>Agreement</th>
                                    <th>{{@$product_name}} Order / Hull</th>
                                    <th>Branding</th>
                                    <th>User Type</th>
                                    <th>User</th>
                                    <th>Assigned By</th>
                                    <th>Assigned At</th>

                                </tr>
                                </thead>
                                <tbody>


                                @foreach(@$assignments as $assignment)
                                    <tr>
                                        <td>
                                            <a target="_blank"
                                               href="{{ route('boat_order_agreement.edit', @$assignment->id) }}"
                                               class="text-primary">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            {{-- <a href="#" class="text-info ml-2 preview-agreement" data-id="{{ $assignment->id }}">
                                                 <i class="fa fa-eye"></i>
                                             </a>--}}
                                            <a href="{{ route('boat_order_agreement.download', @$assignment->id) }}"
                                               class="text-danger ml-2" target="_blank">
                                                <i class="fa fa-file-pdf"></i>
                                            </a>
                                        </td>
                                        <td>{{ @$assignment->id }}</td>
                                        <td>{{ @$assignment->agreement_title ?? 'N/A' }}</td>
                                        <td>{{ @$assignment->order_id }} - Hull: {{ @$assignment->hull_id }}</td>
                                        <td>{{ @$assignment->branding_name ?? 'N/A' }}</td>
                                        <td>{{ ucfirst(@$assignment->user_type) }}</td>
                                        <td>{{ @$assignment->user_name ?? 'N/A' }}</td>
                                        <td>{{ @$assignment->assigned_by_name ?? 'System' }}</td>
                                        <td>{{ \Carbon\Carbon::parse(@$assignment->assigned_at)->format('d M Y H:i') }}</td>


                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div
                                class="tab-pane fade {{ (old('tabuser') ?? session('tabuser')) == 'prospective-tab' ? 'active' : '' }}"
                                id="prospective" role="tabpanel" aria-labelledby="prospective-tab">


                            <div class="mt-3" id="dealershipFormSection">
                                <div class="card card-body">

                                    <form action="{{ route('dealership.store') }}" method="POST">
                                        @csrf
                                        <div class="row align-items-end">
                                            <div class="col-md-8">
                                                <label for="dealership_form"><strong>Choose a Dealership Form:</strong></label>
                                                <select name="dealership_form" id="dealership_form" class="form-control"
                                                        required>
                                                    <option value="">Select</option>
                                                    @foreach (@$formNames as $name)
                                                        <option value="{{ $name }}">{{ ucfirst($name) }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4 d-flex align-items-end">
                                                <input type="hidden" name="dealershipid" id="dealershipid"
                                                       value="{{@$prospectivedealer->user_id}}"/>
                                                <button type="submit" class="btn green-btn ms-2">Save</button>
                                            </div>
                                        </div>
                                    </form>


                                </div>
                            </div>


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
                                        <?php foreach (@$dealershipforms as $dealershipform) { ?>
                                        <tr class="data-row row1 odd ui-sortable-handle">
                                            <td>
                                                <a title="Edit Order"
                                                   href="/dealershipform/{{$dealershipform->id}}/edit">
                                                    <i style="text-align: center;" class="fas fa-edit"
                                                       type="submit" value="Edit" id=""></i>
                                                </a>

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
                    @foreach(@$emailLogs as $value)
                        <div class="modal fade" id="exampleModal_{{ $value->id }}" tabindex="-1"
                             aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static"
                             data-keyboard="false">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Viewing Email Message</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p><b>To:</b>
                                            @php
                                                $emails = json_decode($value->to, true); // decode into array
                                                                                            if ( !is_array($emails)) {
                                                                                                $emails = []; // force empty array to avoid foreach error
                                                                                            }
                                            @endphp
                                            @foreach($emails as $email)
                                                <label class="badge badge-dark">{{ $email }}</label>&nbsp;
                                            @endforeach
                                        </p>
                                        <p><b>Subject:</b> {{ $value->subject }}</p>
                                            <?php echo html_entity_decode($value->body); ?>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn red-btn" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

        @if(@$prospectivedealer)
            <div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog">

                    <link
                            href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css"
                            rel="stylesheet">

                    <script
                            src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>
                    <script type="text/javascript">

                        Dropzone.options.dropzone =
                            {
                                maxFiles: 10,
                                maxFilesize: 50,
                                //~ renameFile: function(file) {
                                //~ var dt = new Date();
                                //~ var time = dt.getTime();
                                //~ return time+"-"+file.name;    // to rename file name but i didn't use it. i renamed file with php in controller.
                                //~ },
                                acceptedFiles: ".jpeg,.jpg,.png,.gif,application/pdf,.mp4,.mkv,.avi,.doc, .docx",
                                addRemoveLinks: true,
                                timeout: 50000,
                                init: function () {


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
                                                url: '/prospectivedealer/DeleteAttachments/' + {{@$prospectivedealer->id}},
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
                                    let last_counter = $('#attachment_table tr').last().attr('id');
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
                                        '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteAttachmentRow($(this),' + response.lastinsert.id + ',' + table_counter + ')" id="attachment-delete" data-id=' + response.lastinsert.id + '><i class="fas fa-trash" ></i></a></td>' +
                                        '<td class="c">' + table_counter + '</td>' +
                                        '<td class="result_id" style="display: none;">' + response.lastinsert.id + '</td>' +
                                        '<td class="created_by">' + finalDate + '</td>' +
                                        '<td class="created_from">' + response.lastinsert.name + '</td>' +
                                        '<td id="image_name" class="image_name" data-value="' + response + '"><a id="show-attachment-prospective" data-item-id="' + response.lastinsert.id + '" title="' + response.lastinsert.filename + '"  >' + response.lastinsert.filename + '</a></td>' +
                                        '</tr>';


                                    $('#attachment_table').append(html);
                                    //   console.log(response);
                                    file.previewElement.id = response.success;

                                    $('.dz-preview').remove();

                                    $('#uploadModal').modal('hide');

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
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="modal-title" id="myModalLabel">Upload File(s)</h4>
                            <button type="button" class="close" data-dismiss="modal" id="clear-dropzone"
                                    aria-label="Close"><span
                                        aia-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">

                            <form action="{{ route('prospectivedealer.storeDropzone') }}" method="post"
                                  enctype="multipart/form-data" id="dropzone" class="dropzone">
                                @csrf
                                <div>
                                    <h3>Upload Multiple Documents By Click On Box</h3>
                                </div>

                                <input type='hidden' name='prospectivedealerid' id='prospectivedealerid'
                                       value="{{@$prospectivedealer->user_id}}">
                                <input type='hidden' name='_token' value='{{csrf_token()}}'>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary w-100" id="clear-dropzone"
                                    data-dismiss="modal">Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Attachment Modal -->
            <div class="modal fade" id="add-new-modal-bailment" tabindex="-1" role="dialog"
                 aria-labelledby="add-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">Add New APPLICANT FOR BAILMENT FACILITY </h5>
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
                                            <label class="col-form-label required"
                                                   for="newbailment_surname">Surname</label>
                                            <input type="text" name="newbailment_surname" class="form-control"
                                                   id="newbailment_surname" required>
                                        </div>
                                        <!-- /desc -->
                                        <!-- Take -->
                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_name">Given
                                                Name/s</label>
                                            <input type="text" name="newbailment_name" class="form-control"
                                                   id="newbailment_name">
                                        </div>
                                        <!-- /Take -->
                                        <!-- dealer_price -->
                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_age">Age</label>
                                            <input type="number" name="newbailment_age" class="form-control"
                                                   id="newbailment_age" required>
                                        </div>
                                        <!-- /dealer_price -->
                                        <!-- retail_price -->
                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_dob">Date of
                                                Birth</label>
                                            <input type="date" name="newbailment_dob" class="form-control"
                                                   id="newbailment_dob" required>
                                        </div>
                                        <!-- /retail_price -->
                                        <!-- part_number -->
                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_drno">Driver’s
                                                License
                                                No:</label>
                                            <input type="text" name="newbailment_drno" class="form-control"
                                                   id="newbailment_drno" required>
                                        </div>
                                        <!-- /part_number -->

                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_drexpiry">Driver's
                                                License
                                                Expiry:</label>
                                            <input type="date" name="newbailment_drexpiry" class="form-control"
                                                   id="newbailment_drexpiry" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="newbailment_work">Work Telephone:</label>
                                            <input type="text" name="newbailment_work" class="form-control"
                                                   id="newbailment_work" required>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_mobile">Mobile
                                                Telephone:</label>
                                            <input type="text" name="newbailment_mobile" class="form-control"
                                                   id="newbailment_mobile" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_email">Email
                                                Address</label>
                                            <input type="text" name="newbailment_email" class="form-control"
                                                   id="newbailment_email" required>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label required"
                                                   for="newbailment_residence">Address</label>
                                            <input type="text" name="newbailment_residence" class="form-control"
                                                   id="newbailment_residence" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_city">City</label>
                                            <input type="text" name="newbailment_city" class="form-control"
                                                   id="newbailment_city" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_state">State</label>
                                            <input type="text" name="newbailment_state" class="form-control"
                                                   id="newbailment_state" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label required"
                                                   for="newbailment_country">Country</label>
                                            <input type="text" name="newbailment_country" class="form-control"
                                                   id="newbailment_country" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_zip">Zip</label>
                                            <input type="number" name="newbailment_zip" class="form-control"
                                                   id="newbailment_zip" required>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_yearsliving">
                                                Years Living There</label>
                                            <input type="number" name="newbailment_yearsliving" class="form-control"
                                                   id="newbailment_yearsliving" required>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_dateappointed">Date
                                                Appointed Director</label>
                                            <input type="date" name="newbailment_dateappointed" class="form-control"
                                                   id="newbailment_dateappointed" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_share">Shareholder
                                                (Yes /
                                                No)</label>
                                            <div class="form-check">
                                                <input type="radio" class="form-check-input" id="newbailment_share"
                                                       name="optradio" value="Yes">Yes
                                                &nbsp;&nbsp;&nbsp;
                                                <input type="radio" class="form-check-input" id="newbailment_share"
                                                       name="optradio" value="No">No
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label required" for="newbailment_ownership">%
                                                Ultimate
                                                Beneficial Ownership:</label>
                                            <input type="number" step='0.01' name="newbailment_ownership"
                                                   class="form-control"
                                                   id="newbailment_ownership" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary" id="add-submit"
                                        onclick="submitFormValidate()">
                                    Submit
                                </button>
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>

                        </form>
                    </div>


                </div>
            </div>
            <!-- /Attachment Modal -->

            <!-- Attachment Modal -->
            <div class="modal fade" id="edit-modal-bailment" tabindex="-1" role="dialog"
                 aria-labelledby="edit-modal-label"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="edit-modal-label">Edit Applicant</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                        aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" id="edit-body-content">

                            <div class="card text-white bg-dark mb-0">
                                <div class="card-body">
                                    <!-- desc -->
                                    <div class="form-group">
                                        <label class="col-form-label required"
                                               for="newbailment_surname_edit">Surname</label>
                                        <input type="text" name="newbailment_surname_edit" class="form-control"
                                               id="newbailment_surname_edit" required>
                                    </div>
                                    <!-- /desc -->
                                    <!-- Take -->
                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_name_edit">Given
                                            Name/s</label>
                                        <input type="text" name="newbailment_name_edit" class="form-control"
                                               id="newbailment_name_edit">
                                    </div>
                                    <!-- /Take -->
                                    <!-- dealer_price -->
                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_age_edit">Age</label>
                                        <input type="number" name="newbailment_age_edit" class="form-control"
                                               id="newbailment_age_edit" required>
                                    </div>
                                    <!-- /dealer_price -->
                                    <!-- retail_price -->
                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_dob_edit">Date of
                                            Birth</label>
                                        <input type="date" name="newbailment_dob_edit" class="form-control"
                                               id="newbailment_dob_edit" required>
                                    </div>
                                    <!-- /retail_price -->
                                    <!-- part_number -->
                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_drno_edit">Driver’s
                                            License
                                            No:</label>
                                        <input type="text" name="newbailment_drno_edit" class="form-control"
                                               id="newbailment_drno_edit" required>
                                    </div>
                                    <!-- /part_number -->

                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_drexpiry_edit">Driver's
                                            License
                                            Expiry:</label>
                                        <input type="date" name="newbailment_drexpiry_edit" class="form-control"
                                               id="newbailment_drexpiry_edit" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label" for="newbailment_work_edit">Work
                                            Telephone:</label>
                                        <input type="text" name="newbailment_work_edit" class="form-control"
                                               id="newbailment_work_edit" required>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_mobile_edit">Mobile
                                            Telephone:</label>
                                        <input type="text" name="newbailment_mobile_edit" class="form-control"
                                               id="newbailment_mobile_edit" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_email_edit">Email
                                            Address</label>
                                        <input type="text" name="newbailment_email_edit" class="form-control"
                                               id="newbailment_email_edit" required>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label required"
                                               for="newbailment_residence_edit">Address</label>
                                        <input type="text" name="newbailment_residence_edit" class="form-control"
                                               id="newbailment_residence_edit" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_city_edit">City</label>
                                        <input type="text" name="newbailment_city_edit" class="form-control"
                                               id="newbailment_city_edit" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label required"
                                               for="newbailment_state_edit">State</label>
                                        <input type="text" name="newbailment_state_edit" class="form-control"
                                               id="newbailment_state_edit" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label required"
                                               for="newbailment_country_edit">Country</label>
                                        <input type="text" name="newbailment_country_edit" class="form-control"
                                               id="newbailment_country_edit" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_zip_edit">Zip</label>
                                        <input type="number" name="newbailment_zip_edit" class="form-control"
                                               id="newbailment_zip_edit" required>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_yearsliving_edit">
                                            Years Living There</label>
                                        <input type="number" name="newbailment_yearsliving_edit" class="form-control"
                                               id="newbailment_yearsliving_edit" required>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_dateappointed_edit">Date
                                            Appointed Director</label>
                                        <input type="date" name="newbailment_dateappointed_edit" class="form-control"
                                               id="newbailment_dateappointed_edit" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_share_edit">Shareholder
                                            (Yes /
                                            No)</label>

                                        <div class="form-check">
                                            <input type="radio" class="form-check-input optradioyes"
                                                   id="newbailment_share_edityes" name="optradioedit" value="Yes">Yes
                                            &nbsp;&nbsp;&nbsp;
                                            <input type="radio" class="form-check-input optradiono"
                                                   id="newbailment_share_editno" name="optradioedit" value="No">No
                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <label class="col-form-label required" for="newbailment_ownership_edit">%
                                            Ultimate
                                            Beneficial Ownership:</label>
                                        <input type="number" step='0.01' name="newbailment_ownership_edit"
                                               class="form-control"
                                               id="newbailment_ownership_edit" required>
                                    </div>

                                    <input type="hidden" name="bailment_id_edit" class="form-control"
                                           id="bailment_id_edit"
                                           required>
                                </div>

                            </div>


                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" id="edit-submit"
                                    onclick="submitFormValidateEdit()">
                                Update
                            </button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Attachment Modal -->
        @endif
        @push('style')
            <link rel="stylesheet" href="{{ \Illuminate\Support\Facades\URL::asset('css/select2.min.css') }}" defer>
        @endpush
        <?php $prosid = @$prospectivedealer->id == "" ? "0" : @$prospectivedealer->id;
        $usid = @$prospectivedealer->user_id == "" ? "0" : @$prospectivedealer->user_id;
        ?>
        @push('scripts')
            <script src="{{ \Illuminate\Support\Facades\URL::asset('js/select2.min.js') }}"></script>
            <script src="{{ \Illuminate\Support\Facades\URL::asset('js/user.js') }}"></script>
            <script src="{{ \Illuminate\Support\Facades\URL::asset('js/prospective.js') }}"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>

            @php
                $tabGroups = [
                    'tabuser' => session()->get('tabuser', 'home-tab'),

                ];
            @endphp

            <script>

                document.addEventListener('DOMContentLoaded', function () {
                    const exportBtn = document.getElementById('export_pdf_btn');
                    const exportAllBtn = document.getElementById('export_all_btn');

                    if (exportBtn) {
                        exportBtn.addEventListener('click', function () {
                            const from = document.getElementById('from_date').value;
                            const to = document.getElementById('to_date').value;

                            if (!from || !to) {
                                alert("⚠️ Please select both From and To dates.");
                                return;
                            }

                            if (new Date(from) > new Date(to)) {
                                alert("⚠️ The 'From' date cannot be later than the 'To' date.");
                                return;
                            }

                            // Build URL for date-range export
                            const url = "{{ route('users.credits.transactions.pdf') }}"
                                + "?userid={{ $user->id }}"
                                + "&from_date=" + encodeURIComponent(from)
                                + "&to_date=" + encodeURIComponent(to);

                            window.open(url, '_blank');
                        });
                    }

                    if (exportAllBtn) {
                        exportAllBtn.addEventListener('click', function () {
                            // Build URL for export all (no date range)
                            const url = "{{ route('users.credits.transactions.pdf') }}"
                                + "?userid={{ $user->id }}"
                                + "&export_all=1";

                            window.open(url, '_blank');
                        });
                    }
                });


                document.addEventListener('DOMContentLoaded', function () {

                    // Handle clicking on Select All checkboxes
                    document.querySelectorAll('.select-all').forEach(function (selectAllCheckbox) {
                        selectAllCheckbox.addEventListener('change', function () {
                            let targetClass = this.getAttribute('data-target');
                            let isChecked = this.checked;
                            document.querySelectorAll('.' + targetClass).forEach(function (cb) {
                                cb.checked = isChecked;
                            });
                        });
                    });

                    // Handle clicking on individual checkboxes
                    ['boats', 'libraries', 'parts', 'news', 'warranty'].forEach(function (group) {
                        document.querySelectorAll('.' + group).forEach(function (itemCheckbox) {
                            itemCheckbox.addEventListener('change', function () {
                                let allInGroup = document.querySelectorAll('.' + group);
                                let selectAllCheckbox = document.querySelector('#select_all_' + group);
                                let allChecked = Array.from(allInGroup).every(cb => cb.checked);
                                selectAllCheckbox.checked = allChecked;
                            });
                        });
                    });

                });
            </script>
            <script>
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


                $(document).ready(function () {


                    $("#send_email_btn").click(function () {

                        let btn = $(this);
                        let from = $("#from_date").val();
                        let to = $("#to_date").val();

                        // Determine if export_all should be used
                        let exportAll = (from === "" || to === "") ? 1 : 0;

                        // Frontend date validation
                        if (!exportAll && from > to) {
                            alert("From Date cannot be greater than To Date.");
                            return;
                        }

                        let dataToSend = {
                            userid: {{$user->id}},
                            from_date: from,
                            to_date: to,
                            export_all: exportAll,
                        };

                        $.ajax({
                            url: "/admin/send-credit-email",
                            method: "POST",
                            data: dataToSend,
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },

                            beforeSend: function () {
                                // Disable button to prevent spam click
                                btn.prop("disabled", true);

                                // Show loading
                                btn.html("<i class='fa fa-spinner fa-spin'></i> Sending...");
                            },

                            success: function (response) {
                                alert("Email sent successfully!");
                            },

                            error: function (jqXHR) {
                                console.log(jqXHR.responseText);
                                alert("Something went wrong. Email was not sent.");
                            },

                            complete: function () {
                                // Reset button
                                btn.prop("disabled", false);
                                btn.html("<i class='fas fa-envelope'></i> Send Email");
                            }
                        });
                    });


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
                    // Save tab to session on click
                    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
                        const tabId = $(e.target).attr('id');
                        const group = $(e.target).data('tab-group') || 'tab';

                        $.post('/set-tab-session', {
                            _token: '{{ csrf_token() }}',
                            group: group,
                            tab: tabId
                        });
                    });

                    // Restore tabs from session
                    const tabGroups = @json($tabGroups);

                    Object.values(tabGroups).forEach(function (tabId) {

                        const $tabTrigger = $('#' + tabId);
                        const tabPaneId = $tabTrigger.attr('href');
                        if ($tabTrigger.length && tabPaneId) {
                            // Activate tab via Bootstrap (preferred)
                            // $tabTrigger.tab('show');

                            // Fallback: ensure classes are added manually
                            $tabTrigger.addClass('active');
                            $(tabPaneId).addClass('show active');
                        }
                    });
                });


                $('#dealership_form').select2({
                    placeholder: "Select Form",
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

                $('#country').select2({
                    placeholder: "Select Country",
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
                $('#roles').select2({
                    placeholder: "Select Role",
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

                /*    $('#modal_country').select2({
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
                  });*/

                function stopRefresh() {
                    return false;
                }

                function deleteCreditsRow(_this) {

                    var conf = confirm("Are you sure You want to delete this item");

                    if (conf == true) {


                        var row = $(_this).closest(".data-row");


                        var credit_id = row.children(".result_id").text();
                        var amount = row.children(".c_amt").text();


                        $(_this).closest('tr').remove();

                        let rowCount = $('#credit-table tr').length;
                        if (rowCount > 1) {
                            $('#btn-show').css('display', 'block');
                        } else {
                            $('#btn-show').css('display', 'none');
                        }

                        $.ajax({
                            url: '/credits/delete-credit',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'credit_id': credit_id,
                                'amount': amount,
                                'user_id': {{$user->id}},
                            },
                            success: function (result) {

                                alert('Credit Deleted');
                                location.reload(true);

                            }
                        });

                    }
                }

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

                $(document).ready(function () {


                    $('#sentemailcheck').change(function (e) {
                        e.preventDefault();

                        let is_checked = $(this).is(':checked') ? 1 : 0;

                        if (confirm("Are you sure you want to change the email send setting?")) {
                            $.ajax({
                                url: '/update-send-email-user',
                                type: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}',
                                    user_id: {{ $user->id }},
                                    is_checked: is_checked,
                                },
                                success: function (response) {
                                    console.log('Email send status updated:', response);
                                    // Optionally notify user
                                    // alert("Email send preference updated successfully!");
                                },
                                error: function (xhr) {
                                    console.error(xhr);
                                    alert('Error updating email send preference!');
                                }
                            });
                        } else {
                            // Revert checkbox to previous state if user cancels
                            $(this).prop('checked', !is_checked);
                        }
                    });


                    $(document).on('click', ".checkAllassign", function () {

                        if (this.checked) {
                            $(".assigncheck").prop("checked", true);
                        } else {
                            $(".assigncheck").prop("checked", false);
                        }
                    });

                    $(document).on('click', "#add_new_credit", function () {

                        $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                        var options = {
                            'backdrop': 'static'
                        };
                        $("#modal_remove_credit").val('');
                        $("#add_credits-label").text('Add Credit');
                        $("#modal_remove_credit").val('add');
                        $('#add_credits').modal(options);
                    });
                    $(document).on('click', "#edit-credit-show", function () {
                        $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                        var options = {
                            'backdrop': 'static'
                        };
                        $('#edit_credits').modal(options)
                    })
                    $('#edit_credits').on('show.bs.modal', function () {

                        event.preventDefault();
                        var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                        var row = el.closest(".data-row");
                        // get the data

                        var cdate = row.children(".created_date").text();
                        var cdesc = row.children(".c_desc").text();
                        var camt = row.children(".c_amt").text();
                        var creditid = row.children(".result_id").text();

                        // fill the data in the input fields
                        $("#modal_cdate").val(cdate);
                        $("#modal_cdesc").val(cdesc);
                        $("#modal_camt").val(camt);
                        $("#credit_id").val(creditid);


                    })

                    // on modal hide
                    $('#edit_credits').on('hide.bs.modal', function () {
                        $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                        $("#modal_cdate").val('');
                        $("#modal_cdesc").val('');
                        $("#modal_camt").val('');
                    })


                    $(document).on('click', "#remove_credit", function () {
                        $("#add_credits-label").text('Remove Credit');
                        $(this).addClass('edit-item-trigger-clicked'); //useful for identifying which trigger was clicked and consequently grab data from the correct row and not the wrong one.
                        var options = {
                            'backdrop': 'static'
                        };
                        $("#modal_remove_credit").val('remove');
                        $('#add_credits').modal(options);
                    });


                    $(document).on('hide.bs.modal', "#add_credits", function () {
                        // $('#add_credits').on('hide.bs.modal', function () {
                        $('.edit-item-trigger-clicked').removeClass('edit-item-trigger-clicked')
                        $("#credit-description").val('');
                        $("#credit-amount").val('');
                        $("#modal_remove_credit").val('');
                    })

                    $(document).on('click', "#credit-submit", function () {
                        // $('#credit-submit').on('click', function () {

                        var camount = $("#credit-amount").val();
                        var type = $("#modal_remove_credit").val();


                        if (camount == "" || camount == "0.00" || camount == "0") {
                            alert('Please enter Amount');
                            return false;
                        }

                        var desc = $("#credit-description").val();
                        if (desc == "") {
                            alert('Please enter Description');
                            return false;
                        }

                        var currency = $("#currency_invoice :selected").val();
                        if (currency == "") {
                            alert('Please select Currency');
                            return false;
                        }

                        var total_credit = "";
                        if (currency == "usd") {
                            total_credit = {{$total_usdcredit}};
                        }
                        if (currency == "aud") {
                            total_credit = {{$total_audcredit}};
                        }


                        $.ajax({
                            url: '/credits/add-new-credit',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                'camount': camount,
                                'cdesc': $("#credit-description").val(),
                                'cdate': $("#credit-date").val(),
                                'source': 'Manual',
                                'type': type,
                                'user_id': {{$user->id}},
                                'currency': currency,


                            },
                            success: function (result) {

                                var res = result.trtoappend;
                                let table_counter = 0;
                                let last_counter = $('#credit-table tr').last().attr('id');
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

                                var amount = "$" + res.amount;
                                //var total_credit = $("#total_credit").text();
                                if (res.type == "remove") {
                                    amount = "-$" + res.amount;
                                    total_credit = parseFloat(total_credit) - parseFloat(res.amount);
                                    $("#total_credit").text(total_credit);
                                } else {
                                    total_credit = parseFloat(total_credit) + parseFloat(res.amount);
                                    $("#total_credit").text(total_credit);
                                }
                                let html = '<tr class="data-row" id="tr_' + table_counter + '" data-counter="' + table_counter + '">' +

                                    '<td class="c">' + table_counter + '</td>' +
                                    '<td class="result_id" style="display: none;">' + result.id + '</td>' +
                                    '<td class="created_date">' + res.date_added + '</td>' +
                                    '<td id="c_desc" class="c_desc" data-value="' + res.description + '">' + res.description + '</td>' +
                                    '<td id="c_amt" class="c_amt" data-value="' + res.amount + '">' + amount + '</td>' +
                                    '<td id="c_source" class="c_source" data-value="' + res.source + '">' + res.source + '</td>' +
                                    '<td> <a id="edit-credit-show" href="javascript:;" data-item-id="' + result.id + '" title="Edit"><i class="fas fa-edit"></i></a> &nbsp;' +
                                    '<td id="c_currency" class="c_currency" data-value="' + res.currency + '">' + res.currency + '</td>' +
                                    '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteCreditsRow($(this))" id="credit-delet" data-id=' + result.id + '><i class="fas fa-trash"></i></a></td></tr>';

                                $('#credit-table').append(html);
                                $("#credit-description").val('');
                                $("#credit-amount").val('');
                                $('#add_credits').modal('toggle');

                            }
                        });

                    });


                    $(document).on('click', "#credit-edit-submit", function () {

                        var el = $(".edit-item-trigger-clicked"); // See how its usefull right here?
                        var row = el.closest(".data-row");

                        var total_credit = $("#total_credit").text();
                        if (parseFloat(total_credit) < camount) {

                            alert('Please enter Amount less than or equal to ' + total_credit);
                            return false;
                        }

                        var desc = $("#modal_cdesc").val();
                        if (desc == "") {
                            alert('Please enter Description');
                            return false;
                        }
                        $.ajax({
                            url: '/credits/edit-new-credit',
                            type: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {

                                'cdesc': $("#modal_cdesc").val(),
                                'cdate': $("#modal_cdate").val(),
                                'credit_id': $("#credit_id").val(),


                            },
                            success: function (result) {

                                row.children(".created_date").text($("#modal_cdate").val());
                                row.children(".c_desc").text($("#modal_cdesc").val());


                                $("#modal_cdate").val('');
                                $("#modal_cdesc").val('');
                                $("#modal_camt").val('');
                                $('#edit_credits').modal('toggle');


                            }
                        });

                    });


                    $('#brandboats').on('change', function () {

                        let boat_id = $(this).val();
                        $('#financialyear').val('');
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
                                id: {{ $user->id }},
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
                                    alert('Invalid Email Address');
                                }
                            }
                        });
                    });


                    /* $('form').on('click', function (e) {
                         /!*if (!$('#preference_form')[0].checkValidity()) {
                             //e.preventDefault();
                             //e.stopPropagation();
                         } else {*!/
                             let user_id = $("input[name*='user_id']").val();
                             $.ajax({
                                 //url: '/api/users/' + user_id + '/update',
                                 url: "{{url('/product/users/editprofile/receive-orders')}}",
                                type: 'POST',
                                data: {
                                    id: {{ $user->id }},
                                    boat: $('#boat').val(),
                                    part: $('#part').val(),
                                    warranty: $('#warranty').val(),
                                    marketplace: $('#marketplace').val(),
                                    _token: '{{csrf_token()}}'
                                },
                                success: function (result) {
                                    $('#alert_box').show().text('Email Preferences Updated').delay(5000).fadeOut();
                                    console.log(result)
                                },
                                error: function (jqXHR, exception) {
                                    if (jqXHR.status === 422) {
                                        alert('Please Fill All The Details');
                                    }
                                }
                            });
                       // }
                    });*/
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
                        var country = $('#modal_country_new option:selected').val();
                        var state = $('input[name="modal_state_new"]').val();
                        var city = $('input[name="modal_city_new"]').val();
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
                            $("#new_error").text('Please Select State');
                            return false
                        }
                        if (city == "") {
                            $('input[name="modal_city_new"]').focus();
                            $("#new_error").text('Please Select City');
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
                        event.preventDefault();
                        if (confirm("Are you sure you want to Delete Address ID: " + ship_id + '?')) {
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
                                    //   alert('Shipping Address Deleted');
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
                                    alert('Default Shipping Address Updated');
                                    $('.edit-item-trigger-clicked').removeClass('delete-item-trigger-clicked')
                                    window.location.reload();
                                    event.preventDefault();
                                }
                            });
                        }
                    })


                });


                $('#cancel').on('click', function () {
                    location.reload();
                    let value = $(this).data('value');
                    console.log(value)
                    location.href = '/users/' + value + '/edit?page=dealer#email-logs/';
                });

                var current = $('#delarship_status').find(":selected").text();
                $("#delarship_status").on('change', function (e) {
                    var status = $(this).val();
                    var conf = confirm("Are you sure you want to Change Status ?");

                    e.preventDefault();
                    if (conf == true) {
                        if (status) {
                            $.ajax({
                                url: '/prospective/change-status',
                                type: 'POST',
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                data: {
                                    'status': status,
                                    'prospective_id': {{$prosid}},
                                    'user_id': {{@$usid}},
                                },
                                success: function (htmlresponse) {

                                    alert('Status Changes to ' + status);
                                }
                            });
                        }
                    } else {
                        $('#delarship_status').val(current);
                    }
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
                                '<a class="fid" title="Delete" href="javascript:;" onclick="return deleteNotesRow($(this))" id="notes-delet" data-id=' + result.id + '><i class="fas fa-trash"></i></a></td>' +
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

                /* $('form:not(.purchase-plan-form)').on('submit', function (e) {

                     var submitaction = ($("#actionnew").val());

                     e.preventDefault();

                     if (submitaction !== "later") {

                         var n = $("input:checked[name='physical_facilities_locatons[]").length;


                         /!*  if (n < 1) {
                               alert("Please Check at least one Check Box in Locations");
                               $('#physical_facilities_locatons').focus();
                               return false;
                           }*!/

                         /!*if ($('#physical_facilities_locatons').filter(':checked').length < 1) {
                             alert("Please Check at least one Check Box in Locations");
                             $('#physical_facilities_locatons').focus();
                             return false;
                         }*!/
                         // do validation here
                         var datatable = document.getElementById("data_table");
                         var datatable_len = (datatable.rows.length);

                         var performancetable = document.getElementById("performance_table");
                         var performancetable_len = (performancetable.rows.length);

                         var attachmenttable = document.getElementById("attachment_table");
                         var attachmenttable_len = (attachmenttable.rows.length);

                         var bailmenttable = document.getElementById("bailment_table");
                         var bailmenttable_len = (bailmenttable.rows.length);


                         /!* if (datatable_len == 2) {
                              alert('PREVIOUS BUSINESS EXPERIENCE (including non‐Marine) At least one entry is MANDATORY');
                              $('#new_employer').focus();
                              return false;
                          }*!/

                         /!*      if (performancetable_len == 3) {
                                   alert('Performance other brands At least one entry is MANDATORY');
                                   $('#new_year').focus();
                                   return false;
                               }*!/

                         /!*   if (attachmenttable_len == 1) {
                                alert('Please provide your proposed business plan in support of your application as an attachment.');

                                $('#add-item-proposed').focus();
                                return false;
                            }*!/

                         /!* if (bailmenttable_len == 1) {
                              alert('APPLICANT FOR BAILMENT FACILITY At least one entry is MANDATORY');
                              $('#add-bailment').focus();
                              return false;
                          }*!/

                         $("#actionnew").val("save");

                         document.getElementById('prospective_dealer').submit();

                         return true;
                     }
                 });*/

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
                                "<td>  <i title='Delete' class='fas fa-trash' type='button' onclick='delete_row(" + table_len + ")'></i></td></tr>";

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
                        "<td> <i title='Delete' class='fas fa-trash' type='button' onclick='deleteperformance_row(" + table_len + ")'></i></td></tr>";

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
                        "<td>  <i title='Delete'  class='fas fa-trash' type='button' onclick='deletebailment_row(" + table_len + ")'></i></td></tr>";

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
                                    "<td><a id='edit-item' data-item-id='" + res + "'  title='Edit'><i class='fas fa-edit'></i></a> <i title='Delete'  class='fas fa-trash' type='button' onclick='deletebailment_row(" + res + ")'></i></td>" +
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
                                    "<td><a id='edit-item' data-item-id='" + bailment_id + "'  title='Edit'><i class='fas fa-edit'></i></a> <i title='Delete'  class='fas fa-trash' type='button' onclick='deletebailment_row(" + bailment_id + ")'></i></td>" +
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
                                <span id="edit_error"></span>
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
                                    <label class="col-form-label" for="modal-input-id">State</label>
                                    <input type="text" name="modal_state" id="modal_state" class="form-control"
                                           value="" required>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">City</label>
                                    <input type="text" name="modal_city" class="form-control"
                                           id="modal_city" value="" required>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Country</label>
                                    <select id="modal_country" class="form-control" name="modal_country" required>
                                        <option value="">Select Country</option>
                                        @foreach ($countries as $data)
                                            <option value="{{$data->id}}">
                                                {{$data->name}}
                                            </option>
                                            {{--                                        <option--}}
                                            {{--                                            value="{{$data->id}}" {{ ($shipping_address[0]->country == $data->id) ?'selected':'' }}>--}}
                                            {{--                                            {{$data->name}}--}}
                                            {{--                                        </option>--}}
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Zip</label>
                                    <input type="text" name="modal_zip" class="form-control"
                                           id="modal_zip" required>
                                </div>
                                <div class="form-group">
                                    <label class="col-form-label" for="modal-input-id">Methods</label>
                                    <?php //dd($ship); ?>
                                    <select name="modal_method" class="form-control" id="modal_method" required>
                                        <option value="">Select Req Shipping Carrier</option>
                                        @foreach($ship as $shipping)
                                            <option
                                                    value="{{ $shipping->id }}" {{ $shipping->id == $shipping->id ? 'selected' : '' }}>{{ $shipping->carrier }}</option>
                                        @endforeach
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
                                    <span id="new_error"></span>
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

                                        <input id="modal_city_new" class="form-control" name="modal_city_new"
                                               required>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label" for="modal-input-id">State</label>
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
