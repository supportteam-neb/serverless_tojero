@extends($extend)
@section('title', 'Admin Edit Role Permission')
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
                <div class="card-header" style="background: #232f3e !important;">Admin Edit Role Permission
                    <span class="float-right">
                    <a class="btn btn-primary green-btn" href="{{ route('roles.index') }}">Roles</a>
                </span>
                </div>
                <div class="card-body">
                    {!! Form::model($role, ['route' => ['roles.update', $role->id],'method' => 'PATCH']) !!}
                    <div class="form-group">
                        <strong>Name:</strong>
                        {!! Form::text('name', null, array('placeholder' => 'Name','class' => 'form-control')) !!}
                    </div>
<br />
                    <div class="form-group">
                        <strong>User Type:</strong>
                        <select id="user_type" class="form-control" name="user_type" required>
                            <option value=""></option>
                            <option value="admin" {{ ($role->user_type == "admin") ?'selected':'' }}>Admin</option>
                            <option value="user" {{ ($role->user_type == "user") ?'selected':'' }}>User</option>

                        </select>
                    </div>
                    <br />
                    <div class="form-group">
                        <strong>Permission</strong>
                    </div>
                    <div class="form-group">
                        @foreach($getPermission as $key => $roles)
                            <strong>{{ str_replace('_',' ',ucfirst($key)) }}</strong>
                            <p>
                                @foreach($roles as $value)
                                    @if($key == 'price')
                                        {{ Form::checkbox('permission[]', $value['id'], in_array($value['id'], $rolePermissions) ? true : false,
                                                array('class' => 'price', 'id'=>'price' )) }}
                                        {{ $value['name'] }}
                                    @elseif($key=='part')
                                        {{ Form::checkbox('permission[]', $value['id'], in_array($value['id'], $rolePermissions) ? true : false,
                                                                                        array('class' => 'part', 'id'=>'part' )) }}
                                        {{ $value['name'] }}
                                    @else
                                        {{ Form::checkbox('permission[]', $value['id'], in_array($value['id'], $rolePermissions) ? true : false, array('class' => 'name')) }}
                                        {{ $value['name'] }}
                                    @endif

                                    <?php //dump($propertyName) ?>
                                @endforeach
                            </p>
                        @endforeach
                        <?php //dump($getPermission); ?>
                    </div>

                    <button name="redirect" type="submit" class="btn green-btn" value="off">Submit</button>
                    <button name="redirect" type="submit" class="btn green-btn" value="on">Submit and Close</button>
                    <a class="btn red-btn" href="{{ route('roles.index') }}">Cancel</a>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
<!--        <script>
            $('[class="price"]').change(function () {
                if (this.checked) {
                    $('[class="price"]').not(this).prop('checked', false);
                }
            });
            $('[class="part"]').change(function () {
                if (this.checked) {
                    $('[class="part"]').not(this).prop('checked', false);
                }
            });

        </script>-->
    @endpush
@endsection
