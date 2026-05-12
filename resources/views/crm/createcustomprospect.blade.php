@extends('layouts.app')
@section('title', 'Admin Create Leads')

@section('content')

    <style>
        .required:after { content: " *"; color: red; }
        .row.persnoal-info {
            border: 2px solid #ccc !important;
            padding: 10px;
            margin-bottom: 20px;
        }
    </style>

    <div class="container">
        <div class="justify-content-center">

            {{-- ERRORS --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Oops!</strong> Please fix the following errors:
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- SUCCESS --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header custom-admin">
                    Create Prospect
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('prospect.customprospect') }}">Leads</a>
                </span>
                </div>

                <div class="card-body">

                    {{-- 🔒 PREVENT DOUBLE SUBMIT --}}
                    {!! Form::open([
                        'route' => 'prospect.storecustomprospect',
                        'method' => 'POST',
                        'onsubmit' => 'disableSubmitButtons(this)'
                    ]) !!}

                    <input type="hidden" name="redirect" id="redirect_flag" value="off">

                    {{-- ================= PERSONAL INFO ================= --}}
                    <div class="row persnoal-info">
                        <strong>Personal Information</strong>

                        <div class="col-sm-12">
                            <label class="required"><strong>First Name</strong></label>
                            <input class="form-control" name="firstname" value="{{ old('firstname') }}" required>
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Last Name</strong></label>
                            <input class="form-control" name="lastname" value="{{ old('lastname') }}">
                        </div>

                        <div class="col-sm-12">
                            <label class="required"><strong>Phone</strong></label>
                            <input class="form-control" name="cellphone" value="{{ old('cellphone') }}" required>
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Email</strong></label>
                            <input class="form-control" name="email" value="{{ old('email') }}">
                        </div>

                        <div class="col-sm-12">
                            <label><strong>City</strong></label>
                            <input class="form-control" name="city">
                        </div>

                        <div class="col-sm-12">
                            <label><strong>State</strong></label>
                            <input class="form-control" name="state">
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Zip</strong></label>
                            <input class="form-control" name="zip">
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Company</strong></label>
                            <input class="form-control" name="companyname">
                        </div>
                    </div>

                    {{-- ================= LOOKING FOR BOAT ================= --}}
                    <div class="row persnoal-info">
                        <strong>Looking for Boat</strong>

                        <div class="col-sm-12">
                            <label><strong>New / Used</strong></label><br>
                            <label><input type="checkbox" name="userornew[]" value="New"> New</label>
                            <label><input type="checkbox" name="userornew[]" value="Used"> Used</label>
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Brand</strong></label><br>
                            @foreach ($boats as $boat)
                                <label>
                                    <input type="checkbox" name="brand_name[]" value="{{ explode(' ', $boat->name)[0] }}">
                                    {{ explode(' ', $boat->name)[0] }}
                                </label><br>
                            @endforeach
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Model</strong></label>
                            <input class="form-control" name="model_name">
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Size (ft)</strong></label>
                            <input class="form-control" name="size">
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Passenger Count</strong></label>
                            <input type="range" min="9" max="20" value="9" name="passenger_number" class="form-control">
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Budget Range</strong></label>
                            <input type="hidden" id="price_range" name="price_range" value="10000,300000">
                        </div>
                    </div>

                    {{-- ================= CURRENT BOAT ================= --}}
                    <div class="row persnoal-info">
                        <strong>Current Boat</strong>

                        <div class="col-sm-12">
                            <label><strong>Brand</strong></label>
                            <input class="form-control" name="oldbrand">
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Model</strong></label>
                            <input class="form-control" name="oldmodel">
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Colour</strong></label>
                            <input class="form-control" name="oldcolor">
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Current Boat Value</strong></label>
                            <input type="range" min="10000" max="300000" name="boatvalue" class="form-control">
                        </div>
                    </div>

                    {{-- ================= COMMENTS ================= --}}
                    <div class="row persnoal-info">
                        <strong>Additional Comments</strong>

                        <div class="col-sm-12">
                            <textarea class="form-control" name="comments"></textarea>
                        </div>

                        <div class="col-sm-12">
                            <label><strong>Dealer</strong></label>
                            <select name="dealer" class="form-control">
                                <option value="">Select</option>
                                @foreach ($dealers as $dealer)
                                    <option value="{{ $dealer['id'] }}">{{ $dealer['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <br>

                    {{-- ✅ SAFE SUBMIT BUTTONS --}}
                    <button type="submit" class="btn green-btn"
                            onclick="document.getElementById('redirect_flag').value='off'">
                        Submit
                    </button>

                    <button type="submit" class="btn green-btn"
                            onclick="document.getElementById('redirect_flag').value='on'">
                        Submit & Close
                    </button>

                    <a class="btn red-btn" href="{{ route('prospect.home') }}">Cancel</a>

                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>

    {{-- ================= SCRIPTS ================= --}}
    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

        <script>
            function disableSubmitButtons(form) {
                form.querySelectorAll('button[type=submit]').forEach(btn => {
                    btn.disabled = true;
                    btn.innerText = 'Saving...';
                });
            }
        </script>
    @endpush

@endsection
