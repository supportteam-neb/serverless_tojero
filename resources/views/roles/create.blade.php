@extends($extend)
@section('title', 'Admin Create Role')
@section($showcontent)
    <style>
        .container.inner-main.role-create .btn.btn-primary {
            float: inherit !important;
            clear: both;
            margin: 5px 0 !important;
        }
        .container.inner-main.role-create .form-group label {
            float: inherit !important;
            width: 15%;
            margin: 10px auto;
        }
    </style>
    <div class="container inner-main role-create">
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
                <div class="card-header" style="background: #232f3e !important;">Admin Create Role
                    <span class="float-right">
                    <a class="btn green-btn" href="{{ route('roles.index') }}">Roles</a>
                </span>
                </div>
                <div class="card-body">
                    {!! Form::open(array('route' => 'roles.store','method'=>'POST')) !!}
                    <strong>Name:</strong>
                    <div class="form-group">
                        {!! Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control')) !!}
                    </div>
<br />
                    <strong>User Type:</strong>
                        <div class="form-group">

                            <select id="user_type" class="form-control" name="user_type" required>
                                <option value=""></option>
                                <option value="admin">Admin</option>
                                <option value="user">User</option>

                            </select>
                        </div>
<br />
                    <strong>Permission:</strong>
                    <div class="form-group">
                        <br/>
                        @foreach($permission as $value)
                            <label>{{ Form::checkbox('permission[]', $value->id, false, array('class' => 'name')) }}
                                {{ $value->name }}</label>
                            <br/>
                        @endforeach
                    </div>
                    <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                    <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                    <a class="btn red-btn" href="{{ route('roles.index') }}">Cancel</a>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
