@extends($extend)
@section('title', 'Admin Show Permission')
@section($showcontent)
    <div class="container">
        <div class="justify-content-center">
            @if (\Session::has('success'))
                <div class="alert alert-success">
                    <p>{{ \Session::get('success') }}</p>
                </div>
            @endif
            <div class="card">
                <div class="card-header" style="background: #232f3e !important;">Admin Show Permission
                @can('role-create')
                        <span class="float-right">
                        <a class="btn green-btn" href="{{ route('permissions.index') }}">Back</a>
                    </span>
                    @endcan
                </div>
                <div class="card-body">
                    <div class="lead">
                        <strong>Name:</strong>
                        {{ $permission->name }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
