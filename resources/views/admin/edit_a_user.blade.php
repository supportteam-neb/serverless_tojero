@extends('layouts.app')

@section('title'){{ 'Edit a new user' }} @endsection
@section('content')
    <div class="container">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Edit a User</h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="{{url('admin/services/save-a-user')}}">
            @csrf
{{--            <div class="form-row">--}}
{{--                <div class="form-group col-md-6">--}}
{{--                    <label for="name">Name*</label>--}}
{{--                    <input type="text" class="form-control" id="name" placeholder="Name" name="name"--}}
{{--                           value="{{old('name')}}">--}}
{{--                </div>--}}
{{--                <div class="form-group col-md-6">--}}
{{--                    <label for="address-1">Address[1]*</label>--}}
{{--                    <input type="text" class="form-control" id="address" placeholder="Area, Building"--}}
{{--                           name="address_1" value="{{old('address_1')}}">--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="form-row">--}}
{{--                <div class="form-group col-md-6">--}}
{{--                    <label for="address-2">Address[2]</label>--}}
{{--                    <input type="text" class="form-control" id="address-2" placeholder="Apartment, studio, or floor"--}}
{{--                           name="address_2">--}}
{{--                </div>--}}
{{--                <div class="form-group col-md-6">--}}
{{--                    <label for="city">City</label>--}}
{{--                    <input type="text" class="form-control" id="city" placeholder="City" name="city"--}}
{{--                           value="{{old('city')}}">--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="form-row">--}}
{{--                <div class="form-group col-md-4">--}}
{{--                    <label for="state">State</label>--}}
{{--                    <select id="state" class="form-control" name="state">--}}
{{--                        <option>--Select state--</option>--}}
{{--                        <option value="news_south_wales">New South Wales</option>--}}
{{--                        <option value="queensland">Queensland</option>--}}
{{--                        <option value="south_australia">South Australia</option>--}}
{{--                        <option value="tasmania">Tasmania</option>--}}
{{--                        <option value="victoria">Victoria</option>--}}
{{--                        <option value="western_australia">Western Australia</option>--}}
{{--                    </select>--}}
{{--                </div>--}}
{{--                <div class="form-group col-md-2">--}}
{{--                    <label for="inputZip">Zip</label>--}}
{{--                    <input type="text" class="form-control" id="inputZip" name="zip" value="{{ old('zip') }}">--}}
{{--                </div>--}}
{{--                <div class="form-group col-md-6">--}}
{{--                    <label for="country">Country</label>--}}
{{--                    <input type="text" class="form-control" id="country" placeholder="Country" value="AUSTRALIA"--}}
{{--                           name="country" value="{{ old('country') }}">--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="form-row">--}}
{{--                <div class="form-group col-md-6">--}}
{{--                    <label for="phone">Phone</label>--}}
{{--                    <input type="text" class="form-control" id="phone" placeholder="Phone" name="phone"--}}
{{--                           value="{{ old('phone') }}">--}}
{{--                </div>--}}
{{--                <div class="form-group col-md-6">--}}
{{--                    <label for="email">Email</label>--}}
{{--                    <input type="email" class="form-control" id="email" placeholder="Email" name="email"--}}
{{--                           value="{{ old('email') }}">--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="form-row">--}}
{{--                <div class="form-group col-md-6">--}}
{{--                    <label for="roles">Roles</label>--}}
{{--                    <select id="roles" class="form-control" name="role">--}}
{{--                        <option>--Select role--</option>--}}
{{--                        <option value="user">User</option>--}}
{{--                        <option value="customer">Customer</option>--}}
{{--                        <option value="dealer">Dealer</option>--}}
{{--                    </select>--}}
{{--                </div>--}}
{{--                <div class="form-group col-md-6">--}}
{{--                    <label for="password">Password</label>--}}
{{--                    <input type="text" class="form-control" id="percentage" placeholder="percentage"--}}
{{--                           value="{{ Str::random(7)  }}"--}}
{{--                           name="percentage">--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="form-row">--}}
{{--                <div class="form-group col-md-3">--}}
{{--                    <label for="password">Percentage</label>--}}
{{--                    <input type="text" class="form-control" id="password" placeholder="Password"--}}
{{--                           value="0" name="password">--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <p>Assign To</p>--}}
{{--            @foreach($data as $boat)--}}
{{--                <div class="form-check">--}}
{{--                    <input class="form-check-input" type="checkbox" value="{{ ($boat->name) }}"--}}
{{--                           id="{{$boat->name}}"--}}
{{--                           name="boats[]" {{ (is_array(old('boats')) && in_array($boat->name, old('boats'))) ? ' checked' : '' }}>--}}
{{--                    <label class="form-check-label" for="{{$boat->name}}">--}}
{{--                        {{$boat->name}}--}}
{{--                    </label>--}}
{{--                </div>--}}
{{--            @endforeach--}}
{{--            <br/>--}}
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
@endsection

