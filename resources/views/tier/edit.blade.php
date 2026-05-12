@extends('layoutmaster.app')
@section('title', 'Admin Edit Tier')
@section('contentmaster')

    <style type="text/css">

        .tagline {
            font-size: 25px;
            color: #1a4d80;
            font-weight: bold;
        }
    </style>
    <div class="container inner-main">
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
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Edit Tier
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('tiers.index') }}">Tiers</a>
                </span>
                </div>

                <div class="card-body">
                    <form action="{{ route('tiers.update',$tierdata->id) }}" method="POST"   enctype="multipart/form-data">
                        @method('put')

                        @csrf
                        <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">
                            <div class="form-group">
                                <strong>Tier Name:</strong>
                                <input type="text" name="tier_name" value="{{ $tierdata->tier_name }}" class="form-control"
                                       placeholder="Tier Name">
                            </div>

                            <div class="form-group">
                                <strong>Max Dealer:</strong>

                                <input  name="max_dealers" type="number" class="form-control" value="{{ $tierdata->max_dealers }}" required>
                            </div>

                            <div class="form-group">
                                <strong>Max CRM:</strong>

                                <input  name="max_crm" type="number" class="form-control" value="{{ $tierdata->max_crm }}" required>
                            </div>

                            <div class="form-group">
                                <strong>Max Lead:</strong>

                                <input  name="max_leads" type="number" class="form-control" value="{{ $tierdata->max_leads }}" required>
                            </div>

                            <div class="form-group">
                                <strong>Max Customer:</strong>

                                <input  name="max_customer" type="number" class="form-control" value="{{ $tierdata->max_customer }}" required>
                            </div>

                            <div class="form-group">
                                <strong>Xero Integration</strong>
                                <select id="xero_integration" class="form-control" name="xero_integration" required>
                                    <option value="">Select</option>
                                    <option value="Yes" {{ ($tierdata->xero_integration == "Yes") ?'selected':'' }}>Yes</option>
                                    <option value="No" {{ ($tierdata->xero_integration == "No") ?'selected':'' }}>No</option>

                                </select>
                            </div>

                            <div class="form-group">
                                <strong>Warranty Management</strong>
                                <select id="warranty_management" class="form-control" name="warranty_management" required>
                                    <option value="">Select</option>
                                    <option value="Yes" {{ ($tierdata->warranty_management == "Yes") ?'selected':'' }}>Yes</option>
                                    <option value="No" {{ ($tierdata->warranty_management == "No") ?'selected':'' }}>No</option>

                                </select>
                            </div>

                            <div class="form-group">
                                <strong>Parts Management</strong>
                                <select id="parts_management" class="form-control" name="parts_management" required>
                                    <option value="">Select</option>
                                    <option value="Yes" {{ ($tierdata->parts_management == "Yes") ?'selected':'' }}>Yes</option>
                                    <option value="No" {{ ($tierdata->parts_management == "No") ?'selected':'' }}>No</option>

                                </select>
                            </div>



                            <div class="form-group">
                                <strong>Home Dashboard</strong>
                                <select id="home_dashboard" class="form-control" name="home_dashboard" required>
                                    <option value="">Select</option>
                                    <option value="Yes" {{ ($tierdata->home_dashboard == "Yes") ?'selected':'' }}>Yes</option>
                                    <option value="No" {{ ($tierdata->home_dashboard == "No") ?'selected':'' }}>No</option>

                                </select>
                            </div>

                            <div class="form-group">
                                <strong>Multiple Currency</strong>
                                <select id="multiple_currency" class="form-control" name="multiple_currency" required>
                                    <option value="">Select</option>
                                    <option value="Yes" {{ ($tierdata->multiple_currency == "Yes") ?'selected':'' }}>Yes</option>
                                    <option value="No" {{ ($tierdata->multiple_currency == "No") ?'selected':'' }}>No</option>

                                </select>
                            </div>




                            <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                            <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close
                            </button>
                            <a class="btn red-btn" href="{{ route('tiers.index') }}">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
