@extends('layouts.app')
@section('title', 'Admin Edit Color Code')
@section('content')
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
                <div class="card-header" style="background: #232f3e !important;">Admin Edit Color Code
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('colorcode.index') }}">Color Code</a>
                </span>
                </div>

                <div class="card-body">
                    <form action="{{ route('colorcode.update',$boats->id) }}" method="POST">
                        @method('put')

                        @csrf

                        <div class="form-group">
                            <strong>Name:</strong>
                            <input type="text" name="name" value="{{ $boats->name }}" class="form-control"
                                   placeholder="Name">
                        </div>
                        <div class="form-group">
                            <strong> Color Code: </strong>
                            <input type="text" name="code" value="{{ $boats->code }}" class="form-control"
                                   placeholder="Color Code">
                        </div>

                        <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                        <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                        <a class="btn red-btn" href="{{ route('colorcode.index') }}">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
