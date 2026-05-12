@extends('layouts.app')
@section('title', 'Admin Edit Freight')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                @if (\Session::has('success'))
                    <div class="alert alert-success">
                        <p>{{ \Session::get('success') }}</p>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header" style="background: #232f3e !important;">{{ __('Admin Edit Freight') }}
                        <span class="float-right">
                    <a class="btn green-btn" href="{{ route('freight.index') }}">Back</a>
                </span>
                    </div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif


                        {!! Form::model($freight, ['route' => ['freight.update', $freight->id], 'method'=>'PATCH']) !!}
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="">Name</label>
                            <input type="text" name="name" class="form-control textboxtags" value="{{$freight->name}}" required>
                        </div>

                            <div class="form-group">
                                <label for=""><strong>URL</strong></label>
                                <input type="url" name="url" class="form-control" value="{{$freight->url}}" required>
                            </div>




                        <br/>
                        <button name="redirect" type="submit" class="btn green-btn" value="off">Update</button>
                        <button name="redirect" type="submit" class="btn green-btn" value="on">Update and Close</button>
                        <a class="btn red-btn" href="{{ route('freight.index') }}">Cancel</a>
                        {!! Form::close() !!}

                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('style')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @endpush
    <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script type="text/javascript">

    </script>
@endsection
