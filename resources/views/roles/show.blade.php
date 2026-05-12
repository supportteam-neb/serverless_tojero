@extends($extend)
@section('title', 'Admin Role Permission')
@section($showcontent)
    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Role Permission
                @can('role-create')
                        <span class="float-right">
                        <a class="btn btn-primary green-btn" href="{{ route('roles.index') }}">Back</a>
                    </span>
                    @endcan
                </div>
                <div class="card-body">
                    <div class="lead">
                        <strong>Name:</strong>
                        {{ $role->name }}
                    </div>
                    <div class="lead" style="height: auto !important;">
                        <strong>Permissions:</strong>
                        @if(!empty($rolePermissions))
                            @foreach($rolePermissions as $permission)
                                <label class="badge badge-dark">{{ $permission->name }}</label>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
