@extends('layouts.app')
@section('title', 'Admin Create '.($orgsettings->svccomm ?? 'SvcComm'))
@section('content')
    <style>
        .required:after {
            content: " *";
            color: red;
        }
    </style>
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

                <div class="card-header" style="background: #232f3e !important;">Create {{ $orgsettings->svccomm ?? 'SvcComm' }}
                    <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('servicecommunications.index') }}">{{ $orgsettings->svccomm ?? 'SvcComm' }}</a>
                    </span>
                </div>


                <div class="card-body">
                    {!! Form::open(array('route' => 'servicecommunications.store','method'=>'POST', 'id' => 'servicecomm')) !!}

                    <div class="row">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="required"><strong>Mfg:</strong></label>
                                        <select id="mfg" class="form-control" name="mfg" required>
                                            <option value="">Select Boat</option>
                                            <?php if (count($boats) > 0){ ?>
                                            @foreach ($boats as $key => $boat)
                                                <option value="{{$boat->id}}">
                                                    {{$boat->name}}
                                                </option>
                                            @endforeach
                                            <?php } else {
                                            } ?>


                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="required"><strong>Name:</strong></label>
                                        <input type="text" placeholder="Name" class="form-control" id="name" required
                                               name="name"
                                               value="{{ old('name') }}"/>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="required"><strong>Level:</strong></label>

                                        <select id="level" class="form-control" name="level" required>
                                            <option value="">Select Level</option>
                                            <option value="Service Bulletin">Service Bulletin</option>
                                            <option value="Service Alert">Service Alert</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="required"><strong>Communication #:</strong></label>
                                        <input type="text" placeholder="Communication" class="form-control"
                                               id="communication" required
                                               name="communication"
                                               value="{{ old('communication') }}"/>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Safety Recall #:</strong></label>
                                        <input type="text" placeholder="Safety Recall" class="form-control"
                                               id="safety_recall"
                                               name="safety_recall"
                                               value="{{ old('safety_recall') }}"/>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Recall Issued By:</strong></label>
                                        <input type="text" placeholder="Recall Issued By" class="form-control"
                                               id="recall_issued_by"
                                               name="recall_issued_by"
                                               value="{{ old('recall_issued_by') }}"/>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name"><strong>Recall Date:</strong></label>
                                        <div class='input-group date' id="recall_date">
                                            <input type='date' name="recall_date" id='recall_date'
                                                   class="form-control"
                                                   value=""/>
                                            <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"
                                                                                  id='planned_pre_prod'></span></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="required"><strong>Coverage Type:</strong></label>

                                        <select id="coverage_type" class="form-control" name="coverage_type" required>
                                            <option value="">Select Coverage Type</option>
                                            <option value="Service Covered If Under Warranty">Service Covered If Under Warranty</option>
                                            <option value="Always Covered">Always Covered</option>

                                        </select>

                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="name" class="required"><strong>Must Be Corrected:</strong></label>

                                        <select id="must_be_corrected" class="form-control" name="must_be_corrected" required>
                                            <option value="">Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="no">no</option>

                                        </select>

                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">

                                    <div class="form-group">
                                        <label for="name" class="required"><strong>Description:</strong></label>
                                        <textarea type="text" rows="15" placeholder="Description" class="form-control"
                                                  id="description" required
                                                  name="description"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <br/>
                    <div class="form-group" style="text-align: center !important;">
                        {{--                        <button type="submit" class="btn btn-primary" id="boats">Submit</button>--}}
                        <button name="redirect" type="submit" class="btn green-btn text-center" value="off"
                                id="service">
                            Submit
                        </button>
                        <button name="redirect" type="submit" class="btn text-center green-btn" value="on"
                                id="service_submit">
                            Submit and Close
                        </button>
                        <a class="btn btn-danger text-center red-btn" href="{{ route('servicecommunications.index') }}">Cancel</a>
                    </div>

                    {!! Form::close() !!}

                </div>
            </div>
        </div>
    </div>

@endsection
