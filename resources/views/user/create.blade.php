@extends($extend)
<?php
if ($_GET[ 'page' ] == 'dealer_create') {
    ?>
@section('title', 'Create '.($orgsettings->dealers ?? 'Dealer'))
<?php
}elseif ($_GET[ 'page' ] == 'admin_create') {
    ?>
@section('title', 'Create Admin')
    <?php
}
    ?>
@section($showcontent)

    <div class="container">
        <div class="justify-content-center">
            <style type="text/css">
                i:hover {
                    cursor: pointer;
                }
            </style>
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
            <div class="card">
                <?php
                if ($_GET[ 'page' ] == 'dealer_create') {
                    ?>
                <div class="card-header" style="background: #232f3e !important;">Create {{ $orgsettings->dealers ?? 'Dealer' }}
                    <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('users.dealers') }}">{{ $orgsettings->dealers ?? 'Dealer' }}</a>
                    </span>
                </div>
                <?php

                } elseif ($_GET[ 'page' ] == 'admin_create') {
                    ?>
                <div class="card-header" style="background: #232f3e !important;">Create Admin
                    <span class="float-right">
                            <a class="btn btn-primary green-btn" href="{{ route('users.index') }}">User</a>
                        </span>
                </div>
                <?php

                }
                ?>


                <div class="card-body">
                    {!! Form::open(array('route' => 'users.store','method'=>'POST', 'id' => 'users')) !!}
                    <?php
                    $isAdmin = 6;
                    if ($_GET[ 'page' ] == 'admin_create') {
                        $isAdmin = 12;
                    } else if ($_GET[ 'page' ] == 'dealer_create') {
                        $isAdmin = 6;
                    }
                    ?>
                    <input type="hidden" name="onpage" id="onpage" value="<?php echo @$_GET['page']; ?>">

                    <div class="row">
                        <div class="col-md-{{ $isAdmin }}">
                            <div class="row">
                                @if($isAdmin == 6)
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Alias</strong></label>
                                        <input type="text" placeholder="Alias" class="form-control" id="name" required
                                               name="name"
                                               value="{{ old('name') }}"/>
                                    </div>
                                </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="business_name"><strong>Business Name</strong></label>
                                            <input type="text"
                                                   placeholder="Business Name"
                                                   class="form-control"
                                                   id="business_name"
                                                   name="business_name"
                                                   value="{{ old('business_name') }}"
                                                   required>
                                        </div>
                                    </div>
                                @endif
                                    {{-- ✅ NEW: Business Licence (after Business Name) --}}
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="business_licence"><strong>Business Licence</strong></label>
                                            <input type="text"
                                                   placeholder="Business Licence"
                                                   class="form-control"
                                                   id="business_licence"
                                                   name="business_licence"
                                                   value="{{ old('business_licence') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="first_name"><strong>First Name</strong></label>
                                            <input type="text"
                                                   placeholder="First Name"
                                                   class="form-control"
                                                   id="first_name"
                                                   name="first_name"
                                                   value="{{ old('first_name') }}"
                                                   required>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="last_name"><strong>Last Name</strong></label>
                                            <input type="text"
                                                   placeholder="Last Name"
                                                   class="form-control"
                                                   id="last_name"
                                                   name="last_name"
                                                   value="{{ old('last_name') }}"
                                                   required>
                                        </div>
                                    </div>

                                    {{-- ✅ NEW: DOB (after Last Name) --}}
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="dob"><strong>Date of Birth</strong></label>
                                            <input type="date"
                                                   class="form-control"
                                                   id="dob"
                                                   name="dob"
                                                   value="{{ old('dob') }}">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="email"><strong>Email</strong></label>
                                        <input placeholder="Email" class="form-control" id="email" name="email"
                                               type="text" required
                                               value="{{ old('email') }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="password"><strong>Password</strong></label>
                                        <div class="form-label-group input-group">
                                            <input name="password" type="password" id="t1" class="form-control password"
                                                   placeholder="Password" required
                                                   pattern="^(?=.*?[A-Z])(?=(.*[a-z]){1,})(?=(.*[\d]){1,})(?=(.*[\W]){1,})(?!.*\s).{8,}$">
                                            <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i id="eye" class="far fa-eye-slash" onclick=""></i>
                                    </span>
                                            </div>
                                            <ul id="d1" class="list-group" style="margin-top: 35px">
                                                <li class="list-group-item list-group-item-success">Password
                                                    Conditions
                                                </li>
                                                <li class="list-group-item" id=d12>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    1 uppercase
                                                    character (min)
                                                </li>
                                                <li class="list-group-item" id=d13>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    1 lowercase
                                                    character (min)
                                                </li>
                                                <li class="list-group-item" id=d14>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    1 special
                                                    character (min)
                                                </li>
                                                <li class="list-group-item" id=d15>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    1 numeric
                                                    character (min)
                                                </li>
                                                <li class="list-group-item" id=d16>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    8 Characters
                                                    (min)
                                                </li>
                                                <li class="list-group-item" id=d17>
                                                    <span class='glyphicon glyphicon-remove' aria-hidden='true'></span>
                                                    Spaces are not
                                                    allowed
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                    @if($isAdmin == 6)
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="address">Address[1]</label>
                                        <input type="text" class="form-control" id="address"
                                               placeholder="Area, Building"
                                               name="address" value="{{ old('address') }}" required>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="city">City</label>
                                        {{--                            <select id="city" class="form-control" name="city" required>--}}
                                        {{--                            </select>--}}
                                        <input id="city" type="text" name="city" class="form-control" required
                                               value="{{ old('city') }}">
                                    </div>
                                </div>
                                    @endif
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="state">State</label>
                                        {{--                            <select id="state" class="form-control" name="state" required>--}}
                                        {{--                            </select>--}}
                                        <input id="state" type="text" name="state" class="form-control" required
                                               value="{{ old('state') }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="country">Country</label>
                                        <select id="country" class="form-control" name="country" required>
                                            <option value="">Select Country</option>
                                            @foreach ($countries as $data)
                                                <option
                                                    value="{{$data->id}}" {{ old('country') == $data->id ? 'selected' : '' }}>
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
                                               value="{{ old('zip') }}"
                                               placeholder="Zip" required>
                                    </div>
                                </div>
                                    @endif
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="text" class="form-control" id="phone" placeholder="Phone"
                                               name="phone"
                                               value="{{ old('phone') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="role"><strong>Role</strong></label>
                                        {!! Form::select('roles', $roles,[], array('class' => 'form-control', 'id'=>'role', 'required')) !!}
                                    </div>
                                </div>


                                    @if($isAdmin == 6)
                                <div class="col-md-12"
                                     style="{{ ($isAdmin == 12) ? 'display:none' : 'display:block' }}">
                                    <div class="form-group">
                                        <label for="roles"><strong>Lattitude</strong></label>
                                        <input type="text" class="form-control" id="lattitude" placeholder="Lattitude"
                                               name="lattitude"
                                               value="{{ old('lattitude') }}" {{ $isAdmin == 12 ? '' : 'required' }}>
                                    </div>
                                </div>
                                <div class="col-md-12"
                                     style="{{ ($isAdmin == 12) ? 'display:none' : 'display:block' }}">
                                    <div class="form-group">
                                        <label for="roles"><strong>Longitude</strong></label>
                                        <input type="text" class="form-control" id="longitude" placeholder="Longitude"
                                               name="longitude"
                                               value="{{ old('longitude') }}" {{ $isAdmin == 12 ? '' : 'required' }}>
                                    </div>
                                </div>
                                    @endif
                            </div>
                        </div>
                        @if($isAdmin == 6)
                        <div class="col-md-6" style="{{ ($isAdmin == 12) ? 'display:none' : 'display:block' }}">
                            <div class="row">

                                @if(count($boats) > 0)
                                    <div class="col-md-12">
                                        <label for="percentage"><strong>{{$product_name}} Base Percentage</strong></label>
                                        <div class="row">

                                            @foreach($boats as $boat)
                                                <div class="col-md-3">
                                                    {{$boat->name}}
                                                    <input type="number" min="0" step="0.01" class="form-control"

                                                           value="0"
                                                           name="product_base_percentage[{{$boat->id}}]"
                                                           id="product_base_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                </div>

                                            @endforeach


                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="percentage"><strong>{{$product_name}} Base Retail Percentage</strong></label>
                                        <div class="row">

                                            @foreach($boats as $boat)
                                                <div class="col-md-3">
                                                    {{$boat->name}}
                                                    <input type="number" min="0" step="0.01" class="form-control"

                                                           value="0"
                                                           name="product_base_retail_percentage[{{$boat->id}}]"
                                                           id="product_base_retail_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                </div>

                                            @endforeach

                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="percentage"><strong>{{$product_name}} Engine {{ $orgsettings->dealers ?? 'Dealer' }} Percentage</strong></label>
                                        <div class="row">

                                            @foreach($boats as $boat)
                                                <div class="col-md-3">
                                                    {{$boat->name}}
                                                    <input type="number" min="0" step="0.01" class="form-control"

                                                           value="0"
                                                           name="product_engine_percentage[{{$boat->id}}]"
                                                           id="product_engine_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                </div>

                                            @endforeach

                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="percentage"><strong>{{$product_name}} Engine Retail Percentage</strong></label>
                                        <div class="row">


                                            @foreach($boats as $boat)
                                                <div class="col-md-3">
                                                    {{$boat->name}}
                                                    <input type="number" min="0" step="0.01" class="form-control"

                                                           value="0"
                                                           name="product_engine_retail_percentage[{{$boat->id}}]"
                                                           id="product_engine_retail_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                </div>

                                            @endforeach


                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="percentage"><strong>{{$product_name}} Percentage</strong></label>
                                        <div class="row">


                                            @foreach($boats as $boat)
                                                <div class="col-md-3">
                                                    {{$boat->name}}
                                                    <input type="number" min="0" step="0.01" class="form-control"

                                                           value="0"
                                                           name="product_percentage[{{$boat->id}}]"
                                                           id="product_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                </div>

                                            @endforeach


                                        </div>
                                    </div>


                                    <div class="col-md-12">
                                        <label for="percentage"><strong>{{$product_name}} Retail Percentage</strong></label>
                                        <div class="row">


                                            @foreach($boats as $boat)
                                                <div class="col-md-3">
                                                    {{$boat->name}}
                                                    <input type="number" min="0" step="0.01" class="form-control"

                                                           value="0"
                                                           name="product_retail_percentage[{{$boat->id}}]"
                                                           id="product_retail_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                </div>

                                            @endforeach


                                        </div>
                                    </div>

                                @endif

                                @if(count($parts) > 0)

                                    <div class="col-md-12">
                                        <label for="percentage"><strong>{{ $orgsettings->part ?? 'Part' }} {{ $orgsettings->dealers ?? 'Dealer' }} Percentage</strong></label>
                                        <div class="row">


                                            @foreach($parts as $boat)
                                                <div class="col-md-3">
                                                    {{$boat->name}}
                                                    <input type="number" min="0" step="0.01" class="form-control"

                                                           value="0"
                                                           name="part_dealer_percentage[{{$boat->id}}]"
                                                           id="part_dealer_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                </div>

                                            @endforeach


                                        </div>
                                    </div>


                                    <div class="col-md-12">
                                        <label for="percentage"><strong>Part Retail Percentage</strong></label>
                                        <div class="row">


                                            @foreach($parts as $boat)
                                                <div class="col-md-3">
                                                    {{$boat->name}}
                                                    <input type="number" min="0" step="0.01" class="form-control"

                                                           value="0"
                                                           name="part_retail_percentage[{{$boat->id}}]"
                                                           id="part_retail_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                </div>

                                            @endforeach


                                        </div>
                                    </div>


                                    <div class="col-md-12">
                                        <label for="percentage"><strong>Warranty Part Percentage</strong></label>
                                        <div class="row">


                                            @foreach($parts as $boat)
                                                <div class="col-md-3">
                                                    {{$boat->name}}
                                                    <input type="number" min="0" step="0.01" class="form-control"

                                                           value="0"
                                                           name="warranty_part_percentage[{{$boat->id}}]"
                                                           id="warranty_part_percentage[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                </div>

                                            @endforeach


                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="percentage"><strong>Hourly Rate</strong></label>
                                        <div class="row">


                                            @foreach($parts as $boat)
                                                <div class="col-md-3">
                                                    {{$boat->name}}
                                                    <input type="number" min="0" step="0.01" class="form-control"

                                                           value="0"
                                                           name="hourly_rate[{{$boat->id}}]"
                                                           id="hourly_rate[{{$boat->id}}]" {{ $isAdmin == 12 ? '' : 'required' }}>
                                                </div>

                                            @endforeach


                                        </div>
                                    </div>

                                @endif


                                <div class="col-md-12">
                                    <div class="form-group">
                                        <strong>Floorplan Finance</strong>
                                        <div class="row">
                                            <div class='col-sm-6'>
                                                Floorplan Finance Facility Requested
                                                <input type="number" min="0" step="0.01" class="form-control"
                                                       placeholder="Floor Finance"
                                                       value="0"
                                                       name="floor_finance"
                                                       id="floor_finance" {{ $isAdmin == 12 ? '' : 'required' }}>
                                            </div>

                                        </div>
                                    </div>

                                </div>

                                    <div class="col-md-12">
                                        <strong>Modules</strong>
                                        <div class="row">

                                            {{-- Boats --}}
                                            <div class="col-sm-2">
                                                <p>
                                                    {{$product_name}}
                                                    <br>
                                                    <input type="checkbox" class="select-all" data-target="boats"> <small>Select All</small>
                                                </p>
                                                @foreach($boats as $boat)
                                                    <div class="form-check">
                                                        <input
                                                            {{ $isAdmin == 12 ? '' : ($loop->first ? 'required data-required-marker' : '') }}
                                                            class="form-check-input boats"
                                                            type="checkbox"
                                                            value="{{ $boat->id }}"
                                                            id="boats_{{$boat->id}}"
                                                            name="boats[]"
                                                            {{ (is_array(old('boats')) && in_array($boat->id, old('boats'))) ? ' checked' : '' }}>
                                                        <label class="form-check-label" for="boats_{{$boat->id}}">
                                                            {{ str_replace('Boats','',$boat->name) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>

                                            {{-- Libraries --}}
                                            <div class="col-sm-2">
                                                <p>
                                                    Libraries
                                                    <br>
                                                    <input type="checkbox" class="select-all" data-target="libraries"> <small>Select All</small>
                                                </p>
                                                @foreach($libraries as $boat)
                                                    <div class="form-check">
                                                        <input
                                                            {{ $isAdmin == 12 ? '' : ($loop->first ? 'required data-required-marker' : '') }}
                                                            class="form-check-input libraries"
                                                            type="checkbox"
                                                            value="{{ $boat->id }}"
                                                            id="libraries_{{$boat->id}}"
                                                            name="libraries[]"
                                                            {{ (is_array(old('libraries')) && in_array($boat->id, old('libraries'))) ? ' checked' : '' }}>
                                                        <label class="form-check-label" for="libraries_{{$boat->id}}">
                                                            {{ $boat->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>

                                            {{-- Parts --}}
                                            <div class="col-sm-2">
                                                <p>
                                                    Parts
                                                    <br>
                                                    <input type="checkbox" class="select-all" data-target="parts"> <small>Select All</small>
                                                </p>
                                                @foreach($parts as $boat)
                                                    <div class="form-check">
                                                        <input
                                                            {{ $isAdmin == 12 ? '' : ($loop->first ? 'required data-required-marker' : '') }}
                                                            class="form-check-input parts"
                                                            type="checkbox"
                                                            value="{{ $boat->id }}"
                                                            id="parts_{{$boat->id}}"
                                                            name="parts[]"
                                                            {{ (is_array(old('parts')) && in_array($boat->id, old('parts'))) ? ' checked' : '' }}>
                                                        <label class="form-check-label" for="parts_{{$boat->id}}">
                                                            {{ $boat->name }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>

                                            {{-- News --}}
                                            <div class="col-sm-2">
                                                <p>
                                                    News
                                                    <br>
                                                    <input type="checkbox" class="select-all" data-target="news"> <small>Select All</small>
                                                </p>
                                                @foreach($news as $boat)
                                                    <div class="form-check">
                                                        <input
                                                            {{ $isAdmin == 12 ? '' : ($loop->first ? 'required data-required-marker' : '') }}
                                                            class="form-check-input news"
                                                            type="checkbox"
                                                            value="{{ $boat->id }}"
                                                            id="news_{{$boat->id}}"
                                                            name="news[]"
                                                            {{ (is_array(old('news')) && in_array($boat->id, old('news'))) ? ' checked' : '' }}>
                                                        <label class="form-check-label" for="news_{{$boat->id}}">
                                                            {{ str_replace('Boats','',$boat->name) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>

                                            {{-- Warranty --}}
                                            <div class="col-sm-2">
                                                <p>
                                                    Warranty
                                                    <br>
                                                    <input type="checkbox" class="select-all" data-target="warranty"> <small>Select All</small>
                                                </p>
                                                @foreach($boats as $boat)
                                                    <div class="form-check">
                                                        <input
                                                            {{ $isAdmin == 12 ? '' : ($loop->first ? 'required data-required-marker' : '') }}
                                                            class="form-check-input warranty"
                                                            type="checkbox"
                                                            value="{{ $boat->name }}"
                                                            id="warranty_{{$boat->id}}"
                                                            name="warranty[]"
                                                            {{ (is_array(old('warranty')) && in_array($boat->name, old('warranty'))) ? ' checked' : '' }}>
                                                        <label class="form-check-label" for="warranty_{{$boat->id}}">
                                                            {{ str_replace('Boats','',$boat->name) }}
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>

                                        </div>
                                    </div>

                            </div>
                        </div>
                        @endif
                    </div>
                    <br>
                    <div class="form-group" style="text-align: center !important;">
                        {{--                        <button type="submit" class="btn btn-primary" id="boats">Submit</button>--}}
                        <button name="redirect" type="submit" class="btn green-btn text-center" value="off"
                                id="boats">
                            Submit
                        </button>
                        <button name="redirect" type="submit" class="btn text-center green-btn" value="on"
                                id="boats_submit">
                            Submit and Close
                        </button>
                        @if(@$_GET['page'] == "dealer_create")

                            <a class="btn red-btn" href="{{ route('users.dealers') }}">Cancel</a>
                        @else
                            <a class="btn red-btn" href="{{ route('users.index') }}">Cancel</a>
                        @endif
                    </div>

                    {!! Form::close() !!}
                    <div class="row">

                        <div class="form-group col-md-12">
                            {{--                            <label for="password"><strong>Password</strong></label>--}}
                            {{--                            <input placeholder="Password" class="form-control pr-password" id="t1" name="password"--}}
                            {{--                                   type="password"--}}
                            {{--                                   value="{{ old('password') }}" required>--}}
                        </div>


                        <!--                        <div class="form-group col-md-12">
                            <label for="parent_company"><strong>Parent Company</strong></label>
                            <select id="parent_company" class="form-control" name="parent_company" required>
                                <option value="">Select Parent</option>
                                <option value="new">Parent Company</option>
                                @foreach ($parentusers as $data)
                            <option value="{{$data->id}}">
                                        {{$data->name}}
                            </option>



                        @endforeach
                        </select>
                    </div>-->

                        {{--  <div class="form-group col-md-12">
                              <label for="percentage"><strong>Boat Percentage</strong></label>
                              <input type="text" class="form-control" id="percentage" placeholder="Percentage"
                                     name="percentage" value="{{ old('percentage') }}" required>
                          </div>--}}


                    </div>
                </div>
            </div>
        </div>
        @push('style')
            <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>
        @endpush
        @push('scripts')
            <script src="{{ \Illuminate\Support\Facades\URL::asset('js/user.js') }}"></script>
            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
            {{--        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>--}}

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    // Handle "Select All" click
                    document.querySelectorAll('.select-all').forEach(function (selectAll) {
                        selectAll.addEventListener('change', function () {
                            let target = this.dataset.target;
                            let checkboxes = document.querySelectorAll('.' + target);
                            checkboxes.forEach(function (cb) {
                                cb.checked = selectAll.checked;
                                cb.dispatchEvent(new Event('change')); // trigger required logic
                            });
                        });
                    });

                    // Handle individual checkbox change
                    document.querySelectorAll('.form-check-input').forEach(function (cb) {
                        cb.addEventListener('change', function () {
                            let groupClass = Array.from(this.classList).find(c => c !== 'form-check-input');
                            if (!groupClass) return;

                            let all = document.querySelectorAll('.' + groupClass);

                            // Update "Select All" state
                            let allChecked = Array.from(all).every(c => c.checked);
                            let selectAll = document.querySelector('.select-all[data-target="' + groupClass + '"]');
                            if (selectAll) selectAll.checked = allChecked;

                            // ✅ Required logic
                            let requiredBox = Array.from(all).find(c => c.hasAttribute('data-required-marker'));
                            if (requiredBox) {
                                if (Array.from(all).some(c => c.checked)) {
                                    requiredBox.removeAttribute('required'); // satisfied
                                } else {
                                    requiredBox.setAttribute('required', 'required'); // re-add if none checked
                                }
                            }
                        });
                    });

                    // Initialize on page load
                    document.querySelectorAll('.select-all').forEach(function (selectAll) {
                        let target = selectAll.dataset.target;
                        let all = document.querySelectorAll('.' + target);

                        // Sync "Select All"
                        let allChecked = Array.from(all).length > 0 && Array.from(all).every(c => c.checked);
                        selectAll.checked = allChecked;

                        // Sync required
                        let requiredBox = Array.from(all).find(c => c.hasAttribute('data-required-marker'));
                        if (requiredBox) {
                            if (Array.from(all).some(c => c.checked)) {
                                requiredBox.removeAttribute('required');
                            } else {
                                requiredBox.setAttribute('required', 'required');
                            }
                        }
                    });
                });
            </script>



            <script>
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
                $('#role').select2({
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

                $(document).ready(function () {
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
                });
            </script>
    @endpush

    {{--    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>--}}
    {{--    <script>--}}
    {{--        $(document).ready(function () {--}}
    {{--            $('#country').on('change', function () {--}}
    {{--                var idCountry = this.value;--}}
    {{--                $("#state").html('');--}}
    {{--                $.ajax({--}}
    {{--                    url: "{{url('/api/fetch-states')}}",--}}
    {{--                    type: "POST",--}}
    {{--                    data: {--}}
    {{--                        country_id: idCountry,--}}
    {{--                        _token: '{{csrf_token()}}'--}}
    {{--                    },--}}
    {{--                    dataType: 'json',--}}
    {{--                    success: function (result) {--}}

    {{--                        ///console.log(result);--}}
    {{--                        $('#state').html('<option value="">Select State</option>');--}}
    {{--                        $.each(result.states, function (key, value) {--}}
    {{--                            $("#state").append('<option value="' + value--}}
    {{--                                .id + '">' + value.name + '</option>');--}}
    {{--                        });--}}
    {{--                        $('#city').html('<option value="">Select City</option>');--}}
    {{--                    }--}}
    {{--                });--}}
    {{--            });--}}

    {{--            $('#state').on('change', function () {--}}
    {{--                var idState = this.value;--}}
    {{--                $("#city").html('');--}}
    {{--                $.ajax({--}}
    {{--                    url: "{{url('/api/fetch-cities')}}",--}}
    {{--                    type: "POST",--}}
    {{--                    data: {--}}
    {{--                        state_id: idState,--}}
    {{--                        _token: '{{csrf_token()}}'--}}
    {{--                    },--}}
    {{--                    dataType: 'json',--}}
    {{--                    success: function (res) {--}}
    {{--                        $('#city').html('<option value="">Select City</option>');--}}
    {{--                        $.each(res.cities, function (key, value) {--}}
    {{--                            $("#city").append('<option value="' + value--}}
    {{--                                .id + '">' + value.name + '</option>');--}}
    {{--                        });--}}
    {{--                    }--}}
    {{--                });--}}
    {{--            });--}}

    {{--            $('.check').on('click', function () {--}}
    {{--                $('.check').not(this).prop('required', false);--}}
    {{--            });--}}
    {{--        });--}}

    {{--    </script>--}}
@endsection
