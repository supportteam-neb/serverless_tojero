@extends($extend)
@section('title', 'Admin Edit Permission')
@section($showcontent)
    <div class="container">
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
                <div class="card-header" style="background: #232f3e !important;">Admin Edit Permission
                    <span class="float-right">
                    <a class="btn green-btn" href="{{ route('permissions.index') }}">Permissions</a>
                </span>
                </div>
                <div class="card-body">
                    {!! Form::model($permission, ['route' => ['permissions.update', $permission->id], 'method'=>'PATCH']) !!}
                    <div class="form-group">
                        <strong>Name:</strong>
                        {!! Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control')) !!}
                    </div>
                    <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                    <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                    <a class="btn red-btn" href="{{ route('permissions.index') }}">Cancel</a>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
