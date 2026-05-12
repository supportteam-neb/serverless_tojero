@extends('layouts.app')
@section('title', 'Admin Edit Library')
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
                <div class="card-header" style="background: #232f3e !important;">Admin Edit Library
                    <span class="float-right">
                    <a class="btn green-btn" href="{{ route('library.index') }}">Libraries</a>
                </span>
                </div>

                <div class="card-body">
                    <form action="{{ route('library.update',$boats->id) }}" method="POST">
                        @method('put')

                        @csrf

                        <div class="form-group">
                            <strong>Name:</strong>
                            <input type="text" name="name" value="{{ $boats->name }}" class="form-control" placeholder="Name">
                        </div>

                        <button name="redirect" value="off" type="submit" class="btn green-btn">Submit</button>
                        <button name="redirect" value="on" type="submit" class="btn green-btn">Submit and Close</button>
                        <a class="btn red-btn" href="{{ route('library.index') }}">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
