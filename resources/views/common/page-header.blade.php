<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm shadow">
    {{--<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">--}}
    <div class="container">
        <a class="navbar-brand" href="javascript:;">
            {{ config('app.name', 'Laravel') }}
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side Of Navbar -->

            <?php
            if (Auth::check()) {
            if (auth()->user()->is_admin) {
            ?>
            <ul class="navbar-nav mr-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                       data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Customer
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <a class="dropdown-item" href="{{url('admin/services/add-a-user')}}">Add a User</a>
                        <a class="dropdown-item" href="{{url('admin/services/edit-a-user')}}">Edit a User</a>
                        <a class="dropdown-item" href="{{url('admin/services/view-users')}}">View Users</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('admin/services/admin-dashboard')}}">Admin Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('admin/services/boats')}}">Boats</a>
                </li>
            </ul>
            <?php
            } else {
            ?>
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{url('users/services/libraries')}}">Libraries</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('users/services/boat-order')}}">Boat Order</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{url('users/services/dashboard')}}">Dashboard</a>
                </li>
            </ul>
        <?php
        }
        }
        ?>

        <!-- Right Side Of Navbar -->
            <ul class="navbar-nav ml-auto">
                <!-- Authentication Links -->
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                    @endif

                @else
                    @if(auth()->user()->is_admin)
                        <li class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle">Testing</a>
                        </li>
                    @endif

                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            {{ Auth::user()->name }}
                        </a>

                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                {{ __('Logout') }}
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
