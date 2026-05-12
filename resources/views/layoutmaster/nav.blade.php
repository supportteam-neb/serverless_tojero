<div class="container-top">
    <div class="container header" data-scroll>



        <a class="navbar-brand" href="{{ url('/homeroot') }}" title="Hullplan">
            <img src="{{ asset('img/img_1.png') }}" class="main-logo" alt="Hullplan" height="35px" width="80px">
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse " id="navbarSupportedContent">
            <ul class="navbar-nav ml-auto">
                @guest

                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                        </li>
                    @endif
                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                        </li>
                    @endif
                @else


                    <li class="nav-item dropdown">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        Leads
                    </span>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">


                           {{-- <li><a class="dropdown-item" href="{{ route('organizations.create') }}">New Organization</a></li>--}}
                            <li><a class="dropdown-item" href="{{ route('leads.index') }}">Leads Dashboard</a></li>
                        </ul>

                    </li>
                    <li class="nav-item dropdown">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        Organizations
                    </span>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">


                            <li><a class="dropdown-item" href="{{ route('organizations.create') }}">New Organization</a></li>
                            <li><a class="dropdown-item" href="{{ route('organizations.index') }}">Organization Dashboard</a></li>
                        </ul>

                    </li>

                    <li class="nav-item dropdown">
                                       <span id="navbarDropdown" class="nav-link dropdown-toggle" role="button"
                                             data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>Tiers</span>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">


                            <li><a class="dropdown-item" href="{{ route('tiers.create') }}">New Tier</a></li>
                            <li><a class="dropdown-item" href="{{ route('tiers.index') }}">Tier Dashboard</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">

                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="{{ route('roles.index') }}">
                            Roles</a>


                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('roles.create') }}">New
                                    Role</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle"  href="{{ route('permissions.index') }}">
                            {{--Admin --}}Permission</a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item"
                                   href="{{ route('permissions.create') }}">New
                                    Permission</a></li>
                        </ul>
                    </li>

                    @if(in_array('user-list',$allowedpermissions))
                        <li class="nav-item dropdown">
                                         <span id="navbarDropdown" class="nav-link dropdown-toggle" role="button"
                                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        Users
                    </span>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item"
                                       href="{{ route('users.create') }}?page=admin_create">New User</a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('users.index') }}">Users
                                        List</a>
                                </li>
                                <!--                                        <li class="dropdown-submenu">
                                            <a class="dropdown-item menu-icon" href="{{ route('users.index') }}">User
                                                List<i class="fas fa-angle-right"></i></a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="{{ route('users.child') }}">Dealer
                                                        Sub Accounts</a></li>
                                            </ul>
                                        </li>-->
                            </ul>
                        </li>
                    @endif

                    <li class="nav-item dropdown">
                <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                      data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                    {{ Auth::user()->name }}</span>
                        <ul class="dropdown-menu dropdown-menu-lg-right" aria-labelledby="navbarDropdown">



                                <li class="dropdown-submenu"><a class="dropdown-item" id="edit-item-profile"
                                                                href="/users/editprofile/{{Auth::user()->id}}">Edit
                                        Profile</a></li>

                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault();
                                                 document.getElementById('logout-form').submit();">
                                    {{ __('Logout') }}
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>

                        </ul>

                    </li>

            </ul>




            @endguest
            </ul>
        </div>
    </div>
</div>
