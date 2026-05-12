@extends('layouts.app')
@section('title', 'Admin Edit Extension')
@section('content')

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
                <div class="card-header" style="background: #232f3e !important;">Admin Edit Extension
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('extension.index') }}">Extension</a>
                </span>
                </div>

                <div class="card-body">
                    <form action="{{ route('extension.update',$boats->id) }}" method="POST"   enctype="multipart/form-data">
                        @method('put')

                        @csrf
                        <div style="border:1px solid #d1d3e2; padding:10px;margin-bottom: 20px;">
                            <div class="form-group">
                                <strong>Name:</strong>
                                <input type="text" name="extension" value="{{ $boats->extension }}" class="form-control"
                                       placeholder="Name">
                            </div>




                        <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                        <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close
                        </button>
                        <a class="btn red-btn" href="{{ route('extension.index') }}">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
