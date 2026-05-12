<div class="container-top">
    <div class="container header" data-scroll>

        @if( Session::has('orig_user') )
            <div id="switchback" style="background: whitesmoke; text-align: center;padding: 10px 10px;">
                <a class="switchbut" href="/admin/user/switch/stop">Switch back to Admin</a>
            </div>
        @endif

            <a class="navbar-brand" href="{{ url('/home') }}" title="Tojero">
                <img src="{{ $orgsettings->logo ? Storage::url($orgsettings->logo) : asset('img/img_1.png') }}"
                     class="main-logo" alt="Tojero" height="35px" width="80px">
            </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="{{ __('Toggle navigation') }}">

            <i class="fa fa-bars"></i>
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
                    {{--@if( Session::has('orig_user') )
                        <li><a class="nav-link" href="/admin/user/switch/stop">Switch back to Admin</a></li>
                    @endif--}}
                    {{-- @if(in_array('admin-dashboard',$allowedpermissions))--}}
                    @if(in_array('admin-dashboard',$allowedpermissions) || in_array('notification-user',$allowedpermissions))
                        <div class="dropdown2" id="searchbar" style="margin-right: 20px;">
                            <!-- Search box. -->
                            <input type="text" id="searchd" placeholder="{{ $orgsettings->searchplaceholder ?? 'Search HIN/BO/PO/WC IDs' }}" />

                            <!-- Suggestions will be displayed in the following div. -->
                            <div class="dropdown-menu" id="display2"></div>
                        </div>
                        {{--@endif--}}

                        <div class="dropdown2" id="DROP">
                            <!-- Counter - Messages -->
                            <abbr class="" id="badge_value2"></abbr> <a class="btn btn-secondary btn btn-outline-dark nav-link {{ request()->is('brief*') ? 'active' : '' }}" type="button" id="dropdownMenuButton2" onclick="btnToggle()"  style="width: 100%;text-align: center;top: 0px !important;" >
                                {{--<i class="fa fa-home" aria-hidden="true" ></i>--}} Catch Up!
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="width: 100%;text-align: center;" id="notify2">
                                {{-- <a class="dropdown-item btn btn-outline-dark" href="/admindashboard?layout=custom_layout"><img src="https://hullplan.com/img/img_1.png"><h3>Overdue: Setup Landing page for alphaebikes.com.au</h3>  <span>Basecamp . Website Dev . Dec 11<span></a>
                                 <a class="dropdown-item" href="/admindashboard?layout=summary_for_edit"><img src="https://hullplan.com/img/img_1.png"><h3>Overdue: Setup Landing page for alphaebikes.com.au</h3>  <span>Basecamp . Website Dev . Dec 11<span></a>
                                 <a class="dropdown-item" href="/admindashboard?layout=schedule_for_edit"><img src="https://hullplan.com/img/img_1.png"><h3>Overdue: Setup Landing page for alphaebikes.com.au</h3>  <span>Basecamp . Website Dev . Dec 11<span></a>
                             --}}
                            </div>
                        </div>
                    @endif
                    @if(in_array('admin-dashboard',$allowedpermissions))
                        <li class="nav-item dropdown">
                            <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                                  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                Admin Area <i class="fas fa-angle-right submenu-icon"></i>
                            </span>
                            <ul class="dropdown-menu " aria-labelledby="navbarDropdown">
                                {{--<li class="dropdown-submenu">
                                    <a class="dropdown-item" id="edit-switch" href="javascript:;"> Switch Account </a>
                                </li>--}}

                                <li class="dropdown-submenu">

                                    @if(in_array('switch-account',$allowedpermissions))
                                        <a class="dropdown-item" id="switch-account" href="#"> Switch Account </a>
                                    @endif

                                </li>
                                <!--                            <li class="dropdown-submenu">
                                <a class="dropdown-item menu-icon" href="javascript:;">Dashboard<i
                                        class="fas fa-angle-right submenu-icon"></i></a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/admindashboard">Boat Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('part-admin-dashboard.index') }}">Part
                                            Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('warrantyclaimsadmin.index') }}">Warranty
                                            Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('marketplaceadmin.index') }}">Marketplace
                                            Dashboard</a></li>
                                </ul>
                            </li>-->
                                @if(in_array('boat-admin',$allowedpermissions))
                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item"
                                           href="{{ route('admindashboard.priority') }}">{{$product_name}}
                                            Priority</a>
                                    </li>
                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item" href="{{ route('admin-view-model.index') }}">View
                                            Model</a>
                                    </li>
                                @endif

                                <li class="dropdown-submenu">
                                    <span class="dropdown-item menu-icon" href="javascript:;">General<i
                                            class="fas fa-angle-right submenu-icon"></i></span>
                                    <ul class="dropdown-menu">

                                        @if(in_array('admin-color-code',$allowedpermissions))
                                            <li class="dropdown-submenu">
                                                <span class="dropdown-item menu-icon"
                                                   >Color Codes<i class="fas fa-angle-right submenu-icon"></i></span>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ route('colorcode.index') }}">
                                                            Color Codes</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('colorcode.create') }}">New
                                                            Color Code</a></li>
                                                </ul>
                                            </li>
                                        @endif

                                        <li><a class="dropdown-item"
                                               href="{{ route('brandings.index') }}">Brandings</a></li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('accounts.index') }}">Bank Accounts</a></li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('email-preferences.index') }}">{{--Admin --}}Email
                                                Preferences</a></li>

                                        <li><a class="dropdown-item"
                                               href="{{ route('email-templates.index') }}">Email Templates</a></li>

                                        <li><a class="dropdown-item"
                                               href="{{ route('freight.index') }}">Freights</a></li>

                                        @if(in_array('role-list',$allowedpermissions))
                                            <li class="dropdown-submenu">
                                                {{--                                        <span class="dropdown-item dropdown-toggle" >--}}{{--Admin --}}{{--Roles</span>--}}
                                                {{--                                        <p class="dropdown-toggle" id="">--}}
                                                <span class="dropdown-item menu-icon" >Roles<i
                                                        class="fas fa-angle-right submenu-icon"></i></span>
                                                {{--<a href="https://google.com">Testing Menu</a>--}}
                                                {{--</p>--}}

                                                <ul class="dropdown-menu">
                                                     <li><a class="dropdown-item" href="{{ route('roles.index') }}">
                                                            Roles</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('roles.create') }}">New
                                                            Role</a></li>
                                                </ul>
                                            </li>
                                        @endif

                                        @if(in_array('permission-list',$allowedpermissions))
                                            <li class="dropdown-submenu">
                                                <span class="dropdown-item menu-icon"
                                                   >
                                                    {{--Admin --}}Permission<i class="fas fa-angle-right submenu-icon"></i>
                                                </span>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('permissions.index') }}">
                                                            Permission</a></li>
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('permissions.create') }}">New
                                                            Permission</a></li>
                                                </ul>
                                            </li>
                                        @endif

                                        @if(in_array('activity-log',$allowedpermissions))
                                            <li class="dropdown-submenu">
                                                <span class="dropdown-item menu-icon" href="javascript:;">Logs<i
                                                        class="fas fa-angle-right submenu-icon"></i></span>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ route('adminGeneralLogs') }}">Admin
                                                            General Logs</a></li>

                                                    @if(in_array('order-log',$allowedpermissions))
                                                        <li><a class="dropdown-item"
                                                               href="{{ route('OrderlogActivity') }}">{{$product_name}}
                                                                Logs</a></li>
                                                    @endif
                                                    @if(@$tiers->parts_management == "Yes")
                                                        @if(in_array('parts-logs',$allowedpermissions))
                                                            <li><a class="dropdown-item" href="{{ route('partLogs') }}">{{ $orgsettings->part ?? 'Part' }}
                                                                    Logs</a></li>
                                                        @endif
                                                    @endif
                                                    <li><a class="dropdown-item" href="{{ route('logActivity') }}">User
                                                            Logs</a></li>
                                                    @if(@$tiers->parts_management == "Yes")
                                                        <li><a class="dropdown-item"
                                                               href="{{ route('WarrantylogActivity') }}">{{ $orgsettings->warranty ?? 'Warranty' }}
                                                                Logs</a></li>
                                                    @endif
                                                    <li><a class="dropdown-item" href="{{ route('NewslogActivity') }}">{{ $orgsettings->news ?? 'News' }}
                                                            Logs</a></li>
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('PrioritylogActivity') }}">Priority
                                                            Logs</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('emailLogs') }}">Email
                                                            Logs</a></li>
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('LibrarylogActivity') }}">{{ $orgsettings->documents ?? 'Documents' }}
                                                            Logs</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('customerLogs') }}">{{ $orgsettings->customer ?? 'Customer' }}
                                                            Logs</a></li>

                                                    <li><a class="dropdown-item"
                                                           href="/chat/logs">Chat Logs</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('allLogs') }}">All
                                                            Logs</a></li>

                                                    <li><a class="dropdown-item" href="{{ route('adminErrorLogs') }}">Admin
                                                            Error Logs</a></li>


                                                </ul>
                                            </li>
                                            <li class="dropdown-submenu">
                                    <span class="dropdown-item menu-icon" href="javascript:;">Extensions<i
                                            class="fas fa-angle-right submenu-icon"></i></span>
                                                <ul class="dropdown-menu">


                                                    <li><a class="dropdown-item" href="{{ route('extension.create') }}">New
                                                            Extension</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('extension.index') }}">Extension
                                                            Lists</a></li>
                                                    <li><a class="dropdown-item" href="{{ route('extension.assign') }}">Assign
                                                            Extension
                                                        </a></li>

                                                </ul>
                                            </li>



                                                <li class="dropdown-submenu">
                                    <span class="dropdown-item menu-icon" href="javascript:;">Form<i
                                            class="fas fa-angle-right submenu-icon"></i></span>
                                                     <ul class="dropdown-menu">

                                                        <li class="dropdown-submenu">
                                    <span class="dropdown-item menu-icon" href="javascript:;">Dealer Profile<i
                                            class="fas fa-angle-right submenu-icon"></i></span>
                                                            <ul class="dropdown-menu">


                                                                <li>
                                                                    <a class="dropdown-item"
                                                                       href="{{ route('form-builder.list') }}">Prospective
                                                                        Forms</a>
                                                                    {{--<a class="dropdown-item" href="{{ route('editadminprospect.editform') }}">Prospective Forms</a>--}}
                                                                </li>

                                                            </ul>
                                                        </li>

                                                        <li class="dropdown-submenu">
                                    <span class="dropdown-item menu-icon" href="javascript:;">{{$product_name}}<i
                                            class="fas fa-angle-right submenu-icon"></i></span>
                                                            <ul class="dropdown-menu">


                                                                <li><a class="dropdown-item"
                                                                       href="{{ route('admindashboard.editreceivedform') }}">Recieved</a>
                                                                </li>

                                                            </ul>
                                                        </li>


                                                        <li><a class="dropdown-item"
                                                               href="{{ route('crm.editcrmform') }}">CRM</a>
                                                        </li>

                                                        <li class="dropdown-submenu">
                                    <span class="dropdown-item menu-icon" href="javascript:;">Agreement Forms<i
                                            class="fas fa-angle-right submenu-icon"></i></span>
                                                            <ul class="dropdown-menu">


                                                                <li><a class="dropdown-item"
                                                                       href="{{ route('boat_order_agreement.index') }}">Assign Dashboard</a></li>
                                                                <li><a class="dropdown-item"
                                                                       href="{{ route('boat_order_agreement.create') }}">New Assign</a></li>
                                                                <li><a class="dropdown-item"
                                                                       href="{{ route('agreement_forms.index') }}">List Agreements
                                                                    </a></li>

                                                            </ul>
                                                        </li>

                                                    </ul>
                                                </li>

                                            <li><a class="dropdown-item"
                                                   href="{{ route('header.edit') }}">Header</a></li>
                                                <li><a class="dropdown-item"
                                                       href="{{ route('labels.index') }}">Serials</a></li>
                                                <li class="dropdown-submenu">

                                                    <a class="dropdown-item" id="blocked-ips"
                                                       href="{{ route('users.ipblocking') }}"> Blocked IP </a>

                                                </li>
                                                <li class="dropdown-submenu">

                                                    <a class="dropdown-item" id=""
                                                       href="{{ route('statuses.index') }}"> Statuses </a>

                                                </li>
                                                <li class="dropdown-submenu">

                                                    <a class="dropdown-item" id=""
                                                       href="/chat/analytics"> Chat Anaytics </a>

                                                </li>

                                </li>
                                @endif
                            </ul>
                        </li>
                        <!-- 3 columns -->
                        {{--<li class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="javascript;">Logs</a>
                            <ul class="dropdown-menu"></ul>
                        </li>--}}

                        @if(in_array('user-list',$allowedpermissions))
                            <li class="dropdown-submenu">
                                        <span class="dropdown-item menu-icon" href="javascript:;">Admin Users<i
                                                class="fas fa-angle-right submenu-icon"></i></span>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item"
                                           href="{{ route('users.create') }}?page=admin_create">New Admin</a>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('users.index') }}">Admin
                                            List</a>
                                    </li>
                                    <!--                                        <li class="dropdown-submenu">
                                            <a class="dropdown-item menu-icon" href="{{ route('users.index') }}">User
                                                List<i class="fas fa-angle-right submenu-icon"></i></a>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="{{ route('users.child') }}">Dealer
                                                        Sub Accounts</a></li>
                                            </ul>
                                        </li>-->
                                </ul>
                            </li>
                        @endif

                        @if(in_array('post-list',$allowedpermissions))
                            <li class="dropdown-submenu">
    <span class="dropdown-item menu-icon" href="javascript:;">
        {{ $orgsettings->news ?? 'News' }} <i class="fas fa-angle-right submenu-icon"></i>
    </span>
                                <ul class="dropdown-menu">
                                    @if(in_array('post-create',$allowedpermissions))
                                        <li><a class="dropdown-item"
                                               href="{{ route('posts.create') }}">Add {{ $orgsettings->news ?? 'News' }}</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('posts.index') }}">{{ $orgsettings->news ?? 'News' }}
                                                List</a></li>
                                        <li><a class="dropdown-item"
                                               href="{{ route('posts.indexCategory') }}">{{ $orgsettings->news ?? 'News' }}
                                                Category</a></li>
                                    @endif
                                </ul>
                            </li>

                        @endif

                        @if(in_array('libraries-list',$allowedpermissions))
                            <li class="dropdown-submenu">
                                        <span class="dropdown-item menu-icon" href="javascript:;">{{ $orgsettings->documents ?? 'Documents' }}<i
                                                class="fas fa-angle-right submenu-icon"></i></span>
                                <ul class="dropdown-menu">

                                    @if(in_array('libraries-add',$allowedpermissions))
                                        <li><a class="dropdown-item" href="{{ route('library.create') }}">New
                                                Library</a></li>
                                        <li><a class="dropdown-item" href="{{ route('library.index') }}">{{ $orgsettings->documents ?? 'Documents' }}
                                                Lists</a></li>
                                    @endif
                                </ul>
                            </li>

                        @endif


                        @if($tiers->parts_management == "Yes")
                            @if(in_array('parts-admin',$allowedpermissions))
                                <li class="dropdown-submenu">
                                        <span class="dropdown-item menu-icon" href="javascript:;">{{ $orgsettings->part ?? 'Parts' }}<i
                                                class="fas fa-angle-right submenu-icon"></i></span>
                                    <ul class="dropdown-menu">

                                        @if(in_array('manufacturer-list',$allowedpermissions))
                                            <li class="dropdown-submenu">
                                                <a class="dropdown-item menu-icon"
                                                   href="{{ route('manufacturer.index') }}">Manufacturer<i
                                                        class="fas fa-angle-right submenu-icon"></i></a>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('manufacturer.create') }}">Add
                                                            Manufacturer</a></li>
                                                </ul>
                                            </li>
                                            <li class="dropdown-submenu">
                                                <a class="dropdown-item menu-icon"
                                                   href="{{ route('partyears.index') }}">Year<i
                                                        class="fas fa-angle-right submenu-icon"></i></a>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('partyears.create') }}">New
                                                            Year</a></li>
                                                </ul>
                                            </li>
                                            <li class="dropdown-submenu">
                                                <a class="dropdown-item menu-icon"
                                                   href="{{ route('catalog.index') }}">Catalog<i
                                                        class="fas fa-angle-right submenu-icon"></i></a>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('catalog.create') }}">New
                                                            {{ $orgsettings->part ?? 'Part' }} Model</a></li>
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('catalog.updatemodels') }}">Update {{ $orgsettings->part ?? 'Part' }}
                                                            Models</a></li>
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('catalog.updatemodeloptions') }}">Update
                                                            {{ $orgsettings->part ?? 'Parts' }}
                                                            Model Options</a></li>
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('catalog.index') }}">{{ $orgsettings->part ?? 'Part' }}
                                                            Models</a></li>
                                                </ul>
                                            </li>
                                        @endif
                                    </ul>
                                </li>
                            @endif
                        @endif
                        @if(in_array('boat-admin',$allowedpermissions))
                            <li class="dropdown-submenu">
                                        <span class="dropdown-item menu-icon" href="javascript:;">{{$product_name}}<i
                                                class="fas fa-angle-right submenu-icon"></i></span>
                                <ul class="dropdown-menu">

                                    <li><a class="dropdown-item"
                                           href="{{ route('columns.hidden') }}">Columns Default</a></li>
                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item menu-icon"
                                           href="{{ route('products.index') }}">{{$product_name}}<i
                                                class="fas fa-angle-right submenu-icon"></i></a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item" href="{{ route('products.create') }}">New
                                                    {{$product_name}}</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item menu-icon"
                                           href="{{ route('productyears.index') }}"><i
                                                class="fas fa-angle-right submenu-icon"></i>Years</a>
                                        <ul class="dropdown-menu">
                                            <li><a class="dropdown-item"
                                                   href="{{ route('productyears.product-list-years') }}">List
                                                    Years</a>
                                            </li>
                                            <li><a class="dropdown-item" href="{{ route('productyears.create') }}">New
                                                    Year</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown-submenu">
                                        <a class="dropdown-item menu-icon"
                                           href="{{ route('productmodels.index') }}"><i
                                                class="fas fa-angle-right submenu-icon"></i>Models</a>
                                        <ul class="dropdown-menu">
                                            <li class="dropdown-submenu">
                                                <a class="dropdown-item menu-icon"
                                                   href="{{ route('productchildmodels.index') }}">Child Models<i
                                                        class="fas fa-angle-right submenu-icon"></i></a>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('productchildmodels.updatechildmodel') }}">Update
                                                            Child Model Options</a></li>
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('productchildmodels.create') }}">New/Update
                                                            Child Model</a></li>
                                                </ul>
                                            </li>
                                            <li><a class="dropdown-item"
                                                   href="{{ route('productmodels.index') }}">{{$product_name}}
                                                    Model</a></li>
                                            <li><a class="dropdown-item"
                                                   href="{{ route('productmodels.modeloptions') }}">Edit Model
                                                    Options</a></li>
                                            <li><a class="dropdown-item"
                                                   href="{{ route('productmodels.editbase') }}">Edit
                                                    Base Price</a></li>
                                            <li class="dropdown-submenu">
                                                <a class="dropdown-item menu-icon"
                                                   href="{{ route('productmodels.create') }}">New Model<i
                                                        class="fas fa-angle-right submenu-icon"></i></a>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item"
                                                           href="{{ route('productmodels.updatemodels') }}">Update
                                                            Models</a></li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </li>


                                </ul>
                            </li>
                        @endif
                        @if(@$tiers->warranty_management == "Yes")
                            @if(in_array('warrantyclaim-admin',$allowedpermissions))
                                <li class="dropdown-submenu">
                                        <span class="dropdown-item menu-icon" href="javascript:;">{{ $orgsettings->warranty ?? 'Warranty' }}<i
                                                class="fas fa-angle-right submenu-icon"></i></span>
                                    <ul class="dropdown-menu">

                                        @if(in_array('admin-dashboard',$allowedpermissions))
                                            <li><a class="dropdown-item" href="{{ route('warrantyclaims.labor') }}">Labour
                                                    Upload</a></li>
                                            <li><a class="dropdown-item" href="{{ route('warrantylabor.index') }}">Labour
                                                    Edit</a></li>
                                            <li><a class="dropdown-item" href="{{ route('warrantyproducts.index') }}">Warranty Product Map</a></li>
                                        @endif
                                    </ul>
                                </li>
                            @endif
                        @endif
            </ul>
            </li>
            @if(in_array('user-guide-admin',$allowedpermissions))
                <li class="nav-item dropdown">
                                <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;"
                                      role="button"
                                      data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    User Guide <i class="fas fa-angle-right submenu-icon"></i>
                                </span>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">

                        <li class="dropdown-submenu">
                            <a class="dropdown-item menu-icon" href="{{ route('categories.index') }}">Categories</a>
                            <ul class="dropdown-menu">

                                <li><a class="dropdown-item" href="{{ route('categories.create') }}">New
                                        Category</a></li>

                            </ul>

                        </li>

                        <li class="dropdown-submenu">
                            <a class="dropdown-item menu-icon"
                               href="{{ route('article.index') }}">Articles</a>
                            <ul class="dropdown-menu">

                                <li><a class="dropdown-item" href="{{ route('article.create') }}">New
                                        Article</a></li>

                            </ul>

                        </li>
                        <li class="dropdown-submenu">
                            <a class="dropdown-item menu-icon" href="{{ route('articlestree') }}">Articles
                                Tree</a>

                        </li>

                    </ul>

                </li>
            @endif

            @if(in_array('crm-customer',$allowedpermissions))

                <li class="nav-item dropdown {{ request()->is('prospect*') ? 'active' : '' }}">
                                <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;"
                                      role="button"
                                      data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ $orgsettings->crm ?? 'CRM' }} <i class="fas fa-angle-right submenu-icon"></i>
                                </span>
                    <ul class="dropdown-menu " aria-labelledby="navbarDropdown">

                        <li class="dropdown-submenu">
                                        <span class="dropdown-item menu-icon" href="javascript:;">{{ $orgsettings->crm ?? 'CRM' }}<i
                                                class="fas fa-angle-right submenu-icon"></i></span>
                            <ul class="dropdown-menu">

                                <li><a class="dropdown-item" href="{{ route('prospect.create') }}">Add
                                        Prospect</a></li>
                                <li><a class="dropdown-item" href="{{ route('prospect.index') }}">{{ $orgsettings->crm ?? 'CRM' }}
                                        List</a></li>
                            </ul>
                        </li>
                        @if(in_array('crm-leads',$allowedpermissions))
                            <li class="dropdown-submenu">
                                            <span class="dropdown-item menu-icon" href="javascript:;">Leads<i
                                                    class="fas fa-angle-right submenu-icon"></i></span>
                                <ul class="dropdown-menu">

                                    <li><a class="dropdown-item"
                                           href="{{ route('prospect.createcustomprospect') }}">Add Lead</a>
                                    </li>
                                    <li><a class="dropdown-item"
                                           href="{{ route('prospect.customprospect') }}">Lead List</a></li>
                                </ul>
                            </li>
                    @endif
                </li>

                </ul>
                {{--  <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                      <li><a class="dropdown-item" href="{{ route('prospect.create') }}">Add Prospect</a></li>
                      <li><a class="dropdown-item" href="{{ route('prospect.index') }}">CRM List</a></li>
                      <li><a class="dropdown-item" href="{{ route('prospect.customprospect') }}">Lead Form Dashboard</a></li>
                      --}}{{--                            <li><a class="nav-link" href="{{ route('customer.index') }}">Customers</a></li>--}}{{--
                  </ul>--}}
                </li>
            @endif

            @if(in_array('customer-list',$allowedpermissions))
                <li class="nav-item dropdown {{ request()->is('customer*') ? 'active' : '' }}">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        {{ $orgsettings->customer ?? 'Customers' }}<i class="fas fa-angle-right submenu-icon"></i>
                    </span>
                    <ul class="dropdown-menu " aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ route('customer.create') }}">Add {{ $orgsettings->customer ?? 'Customer' }}</a></li>
                        <li><a class="dropdown-item" href="{{ route('customer.index') }}">{{ $orgsettings->customer ?? 'Customer' }} List</a></li>
                        {{--                            <li><a class="nav-link" href="{{ route('customer.index') }}">Customers</a></li>--}}
                    </ul>
                </li>
            @endif
            {{--<li><a class="nav-link" href="/admindashboard">Boat</a></li>--}}
            @if(in_array('boat-admin',$allowedpermissions))
                <li class="nav-item dropdown {{ request()->is('admindashboard*') ? 'active' : '' }}">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                       {{$product_name}}<i class="fas fa-angle-right submenu-icon"></i>
                    </span>
                    <ul class="dropdown-menu "  aria-labelledby="navbarDropdown">


                        <li class="dropdown-submenu">
                            <span class="dropdown-item menu-icon" href="javascript:;">Add<i
                                    class="fas fa-angle-right submenu-icon"></i></span>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admindashboard.createquote') }}">
                                        Add {{$product_name}} Quote
                                    </a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('admindashboard.create') }}">
                                        Add {{$product_name}} Orders
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <li class="dropdown-submenu">
                            <span class="dropdown-item menu-icon" href="javascript:;">{{$product_name}}<i
                                    class="fas fa-angle-right submenu-icon"></i></span>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="/admindashboard">{{$product_name}} Dashboard</a></li>
                                <li><a class="dropdown-item" href="/admindashboard/quoteindex">Quote Dashboard</a></li>
                            </ul>
                        </li>

                    </ul>
                </li>
            @endif
            @if(@$tiers->parts_management == "Yes")
                @if(in_array('parts-admin',$allowedpermissions))
                    <li class="nav-item dropdown {{ request()->is('admindashboard*') ? 'active' : '' }}">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                       {{ $orgsettings->part ?? 'Part' }}<i class="fas fa-angle-right submenu-icon"></i>
                    </span>
                    <ul class="dropdown-menu "  aria-labelledby="navbarDropdown">


                        <li class="dropdown-submenu">
                            <span class="dropdown-item menu-icon" href="javascript:;">Add<i
                                    class="fas fa-angle-right submenu-icon"></i></span>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('partquote-admin-dashboard.create') }}">
                                        Add {{ $orgsettings->part ?? 'Part' }} Quote
                                    </a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('part-admin-dashboard.create') }}">
                                        Add {{ $orgsettings->part ?? 'Part' }} Orders
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <li class="dropdown-submenu">
                            <span class="dropdown-item menu-icon" href="javascript:;">{{ $orgsettings->part ?? 'Part' }} Orders<i
                                    class="fas fa-angle-right submenu-icon"></i></span>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('partquote-admin-dashboard.index') }}">{{ $orgsettings->part ?? 'Part' }} Quotes</a></li>
                                <li><a class="dropdown-item" href="{{ route('part-admin-dashboard.index') }}">{{ $orgsettings->part ?? 'Part' }} Orders</a></li>
                            </ul>
                        </li>

                    </ul>
                </li>
                @endif
            @endif
            @if(@$tiers->warranty_management == "Yes")
                @if(in_array('warrantyclaim-admin',$allowedpermissions))
                    <li class="nav-item dropdown {{ request()->is('warrantyclaimsadmin*') ? 'active' : '' }}">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        {{ $orgsettings->warranty ?? 'Warranty' }}<i class="fas fa-angle-right submenu-icon"></i>
                    </span>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('warrantyclaimsadmin.create') }}">Add {{ $orgsettings->warranty ?? 'Warranty' }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('warrantyclaimsadmin.index') }}">{{ $orgsettings->warranty ?? 'Warranty' }} List</a></li>
                            {{--                            <li><a class="nav-link" href="{{ route('customer.index') }}">Customers</a></li>--}}
                        </ul>
                    </li>
                @endif
            @endif
            @if(in_array('marketplace-admin',$allowedpermissions))
                <li class="{{ request()->is('marketplaceadmin*') ? 'active' : '' }}"><a class="nav-link"
                                                                                        href="{{ route('marketplaceadmin.index') }}">{{ $orgsettings->marketplace ?? 'Marketplace' }}</a>
                </li>
            @endif
            @if(in_array('billing',$allowedpermissions))
                <li class="nav-item dropdown {{ request()->is('billing*') ? 'active' : '' }}">
                <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                      data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                   {{ $orgsettings->billing ?? 'Billing' }}<i class="fas fa-angle-right submenu-icon"></i>
                </span>

                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">

                        <li class="dropdown-submenu">
                        <span class="dropdown-item menu-icon" href="javascript:;">Transactions<i
                                class="fas fa-angle-right submenu-icon"></i></span>
                            <ul class="dropdown-menu">
                                @if(in_array('boat-admin',$allowedpermissions))
                                    <li><a class="dropdown-item"
                                           href="{{ route('billing.producttransactions') }}">{{$product_name}}</a>
                                    </li>
                                @endif
                                @if(in_array('transaction-part',$allowedpermissions))
                                    <li><a class="dropdown-item" href="{{ route('billing.parttransactions') }}"> {{ $orgsettings->part ?? 'Part' }} </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                        @if(in_array('billing-invoices',$allowedpermissions))
                            <li><a class="dropdown-item" href="{{ route('billing.invoices') }}">Invoices</a>
                            </li>
                        @endif

                    </ul>


                </li>
            @endif

            @if(in_array('service-comm-admin',$allowedpermissions))
                <li class="{{ request()->is('servicecommunications*') ? 'active' : '' }}"><a class="nav-link"
                                                                                             href="{{route('servicecommunications.index')}}"> {{ $orgsettings->svccomm ?? 'SvcComm' }} </a>
                </li>
            @endif
            @if(in_array('dealers-admin',$allowedpermissions))
                <li class="nav-item dropdown {{ request()->is('users/dealer*') || request()->is('users/child*') ? 'active' : '' }}">
                <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                      data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                    {{ $orgsettings->dealers ?? 'Dealers' }}<i class="fas fa-angle-right submenu-icon"></i>
                </span>

                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ route('users.create') }}?page=dealer_create">New
                                {{ $orgsettings->dealers ?? 'Dealer' }}</a>
                        </li>
                        <li class="dropdown-submenu">
                            <a class="dropdown-item" href="{{ route('users.dealers') }}">{{ $orgsettings->dealers ?? 'Dealers' }} Dashboard</a>
                        </li>
                        <li><a class="dropdown-item" href="{{ route('users.child') }}">{{ $orgsettings->dealers ?? 'Dealer' }}
                                Sub Accounts</a></li>
                    </ul>


                </li>
            @endif

            @endif
            {{--                @can('customer-list')--}}
            {{--                    <li><a class="nav-link" href="{{ route('customer.index') }}">Customers</a></li>--}}
            {{--                @endcan--}}

            @if(in_array('user-guide',$allowedpermissions))
                <li class="{{ request()->is('userguide*') ? 'active' : '' }}"><a class="nav-link"
                                                                                 href="{{route('userguide')}}">User
                        Guide</a></li>
            @endif
            @if(in_array('crm-dealer',$allowedpermissions))

                <li class="nav-item dropdown {{ request()->is('prospect*') ? 'active' : '' }}">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        {{ $orgsettings->crm ?? 'CRM' }}<i class="fas fa-angle-right submenu-icon"></i>
                    </span>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="{{ route('prospect.createprospect') }}">Add Prospect</a></li>
                        <li><a class="dropdown-item" href="{{ route('prospect.home') }}">{{ $orgsettings->crm ?? 'CRM' }} List</a></li>
                    </ul>
                </li>
            @endif
            @if(in_array('dealercustomer-list',$allowedpermissions))
                <li class="nav-item dropdown {{ request()->is('customer*') ? 'active' : '' }}">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        {{ $orgsettings->customer ?? 'Customers' }}<i class="fas fa-angle-right submenu-icon"></i>
                    </span>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li class="dropdown-submenu">
                            <a class="dropdown-item" href="{{ route('customer.createcustomer') }}">
                                Add {{ $orgsettings->customer ?? 'Customers' }}
                            </a>
                        </li>
                        <li class="dropdown-submenu">
                            <a class="dropdown-item" href="{{ route('customer.home') }}">
                                {{ $orgsettings->customer ?? 'Customer' }} List
                            </a>
                        </li>
                    </ul>
                </li>
            @endif

            @if(in_array('boat-order-create',$allowedpermissions))
                <li class="nav-item dropdown {{ request()->is('boat-orders*') || request()->is('view-model*') ? 'active' : '' }}">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        {{$product_name}}<i class="fas fa-angle-right submenu-icon"></i>
                    </span>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        {{--<li class="dropdown-submenu">
                            <a class="dropdown-item" href="{{ route('boat-orders.create') }}">
                                Add Boat Orders
                            </a>
                        </li>--}}

                        <li class="dropdown-submenu">
                            <span class="dropdown-item menu-icon" href="javascript:;">Add<i
                                    class="fas fa-angle-right submenu-icon"></i></span>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('product-order.createquote') }}">
                                        Add {{$product_name}} Quote
                                    </a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('product-orders.create') }}">
                                        Add {{$product_name}} Orders
                                    </a>
                                </li>

                            </ul>
                        </li>


                        {{--<li class="dropdown-submenu">
                            <a class="dropdown-item" href="{{ route('boat-orders.index') }}">
                                Boat Orders
                            </a>
                        </li>--}}

                        <li class="dropdown-submenu">
                            <span class="dropdown-item menu-icon" href="javascript:;">{{$product_name}} Orders<i
                                    class="fas fa-angle-right submenu-icon"></i></span>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('product-order.quoteindex') }}">
                                        {{$product_name}} Quotes
                                    </a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('product-orders.index') }}">
                                        {{$product_name}} Orders
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <li class="dropdown-submenu">
                            <a class="dropdown-item" href="{{ route('product-orders.priority') }}">
                                {{$product_name}} Priority
                            </a>
                        </li>
                        <li class="dropdown-submenu">

                            @if(in_array('boat-view-model',$allowedpermissions))
                                <a class="dropdown-item" href="{{ route('view-model.index') }}">
                                    Price Lists
                                </a>
                            @endif
                        </li>
                    </ul>
                </li>
            @endif

            @if(@$tiers->warranty_management == "Yes")
                @if(in_array('warrantyclaim-list',$allowedpermissions))

                    <li class="nav-item dropdown {{ request()->is('warrantyclaims*') ? 'active' : '' }}">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        {{ $orgsettings->warranty ?? 'Warranty' }}<i class="fas fa-angle-right submenu-icon"></i>
                    </span>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">

                            <li class="dropdown-submenu">
                                <a class="dropdown-item"
                                   href="{{ route('warrantyclaims.quick') }}">Add Quick {{ $orgsettings->warranty ?? 'Warranty' }}
                                    Claim</a>
                            </li>
                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="{{ route('warrantyclaims.create') }}">Add {{ $orgsettings->warranty ?? 'Warranty' }}
                                    Claim</a>
                            </li>
                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="{{ route('warrantyclaims.index') }}">{{ $orgsettings->warranty ?? 'Warranty' }} Claims</a>
                            </li>
                            {{--@can('admin-dashboard')
                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="{{ route('warrantyclaims.labor') }}">Warranty Claims</a>
                            </li>
                            @endcan--}}
                        </ul>
                    </li>
                @endif

            @endif
            @if(@$tiers->parts_management == "Yes")
                @if(in_array('parts-for-all',$allowedpermissions))

                    <li class="nav-item dropdown {{ request()->is('add-parts-order*') || request()->is('add-parts-quote*') ? 'active' : '' }}">
                    <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                        {{ $orgsettings->part ?? 'Part' }}<i class="fas fa-angle-right submenu-icon"></i>
                    </span>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            {{--<li class="dropdown-submenu">
                                <a class="dropdown-item" href="{{ route('boat-orders.create') }}">
                                    Add Boat Orders
                                </a>
                            </li>--}}

                            <li class="dropdown-submenu">
                            <span class="dropdown-item menu-icon" href="javascript:;">Add<i
                                    class="fas fa-angle-right submenu-icon"></i></span>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('add-parts-quote.create') }}">
                                            Add {{ $orgsettings->part ?? 'Part' }} Quote
                                        </a>
                                    </li>

                                    <li><a class="dropdown-item" href="{{ route('add-parts-order.quick') }}">
                                            Add Quick {{ $orgsettings->part ?? 'Part' }} Order
                                        </a>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('add-parts-order.create') }}">
                                            Add {{ $orgsettings->part ?? 'Part' }} Orders
                                        </a>
                                    </li>

                                </ul>
                            </li>

                            <li class="dropdown-submenu">
                            <span class="dropdown-item menu-icon" href="javascript:;">{{ $orgsettings->part ?? 'Part' }} Orders<i
                                    class="fas fa-angle-right submenu-icon"></i></span>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('add-parts-quote.index') }}">
                                            {{ $orgsettings->part ?? 'Part' }} Quotes
                                        </a>
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('add-parts-order.index') }}">
                                            {{ $orgsettings->part ?? 'Part' }} Orders
                                        </a>
                                    </li>

                                </ul>
                            </li>

                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="{{ route('catalog.partscatalog') }}">{{ $orgsettings->part ?? 'Part' }} Catalog</a>
                            </li>

                        </ul>
                    </li>

                @endif
            @endif
            @if(in_array('marketplace-boat',$allowedpermissions))
                <li class="{{ request()->is('marketplace*') ? 'active' : '' }}"><a class="nav-link"
                                                                                   href="{{route('marketplace.index')}}">{{ $orgsettings->marketplace ?? 'Marketplace' }}</a>
                </li>
            @endif

            @if(in_array('service-communications',$allowedpermissions))
                <li class="{{ request()->is('servicecommunications*') ? 'active' : '' }}"><a class="nav-link"
                                                                                             href="{{route('servicecommunications.Dealerindex')}}">{{ $orgsettings->svccomm ?? 'SvcComm' }}</a>
                </li>
            @endif

            @if(in_array('libraries-list',$allowedpermissions))
                {{--  <li><a class="nav-link" href="/libraries">Documents</a></li>--}}
                @if (Auth::user()->hasRole('Dealer'))
                    <li class="{{ request()->is('library*') ? 'active' : '' }}"><a class="nav-link"
                                                                                   href="{{route('library.treegridview')}}">{{ $orgsettings->documents ?? 'Documents' }}</a>
                    </li>
                @else
                    <li class="{{ request()->is('library*') ? 'active' : '' }}"><a class="nav-link"
                                                                                   href="{{route('library.view')}}">{{ $orgsettings->documents ?? 'Documents' }}</a>
                    </li>
                @endif
            @endif

            @if(in_array('post-list',$allowedpermissions))

                @if(in_array('post-news',$allowedpermissions))
                    <li class="{{ request()->is('news*') ? 'active' : '' }}"><a class="nav-link"
                                                                                href="{{ route('posts.news') }}">{{ $orgsettings->news ?? 'News' }}</a>
                    </li>
                @endif
            @endif

            {{-- @if(in_array('notification-admin',$allowedpermissions))
                 <li class="nav nav-item dropdown no-arrow mx-1">
                     <span class="nav-link dropdown-toggle" href="javascript:;" id="messagesDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Notification">
                         <i class="fas fa-bell fa-fw"></i>
                         <!-- Counter - Messages -->
                         <span class="badge badge-danger badge-counter badge-counter" id="badge_value"></span>
                     </span>
                     <!-- Dropdown - Messages -->
                     <ul class="dropdown-menu dropdown-list dropdown-menu-lg-right shadow animated--grow-in"
                         aria-labelledby="navbarDropdown">
                         <li class="dropdown-submenu">
                             <h6 class="dropdown-header">
                                 Notification
                             </h6>
                             <span class="notification-menu"></span>
                             <a class="dropdown-item text-center small text-gray-500" title="View all Notification"
                                href="{{ route('notification.index') }}">See all your Previous Notifications�
                             </a>
                         </li>
                     </ul>
                     --}}{{--                        <div class="dropdown-list dropdown-menu dropdown-menu-lg-right shadow animated--grow-in"--}}{{--
                     --}}{{--                             aria-labelledby="messagesDropdown">--}}{{--
                     --}}{{--                            <h6 class="dropdown-header">--}}{{--
                     --}}{{--                                Notification--}}{{--
                     --}}{{--                            </h6>--}}{{--
                     --}}{{--                            <span class="notification-menu"></span>--}}{{--
                     --}}{{--                            <a class="dropdown-item text-center small text-gray-500" title="View all Notification"--}}{{--
                     --}}{{--                               href="{{ route('notification.index') }}">See all your Previous Notifications�--}}{{--
                     --}}{{--                            </a>--}}{{--
                     --}}{{--                        </div>--}}{{--
                 </li>
             @endif

             @if(in_array('notification-user',$allowedpermissions))
                 <li class="nav-item dropdown no-arrow mx-1">
                     <span class="nav-link dropdown-toggle" href="javascript:;" id="messagesDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                         <i class="fas fa-bell fa-fw"></i>
                         <!-- Counter - Messages -->
                         <span class="badge badge-danger badge-counter badge-counter" id="badge_value"></span>
                     </span>
                     <!-- Dropdown - Messages -->
                     <ul class="dropdown-menu dropdown-list dropdown-menu-lg-right shadow animated--grow-in"
                         aria-labelledby="navbarDropdown">
                         <li class="dropdown-submenu">
                             <h6 class="dropdown-header">
                                 Notification
                             </h6>
                             <span class="notification-menu"></span>
                             <a class="dropdown-item text-center small text-gray-500" title="View all Notification"
                                href="{{ route('notification-user') }}">See all your Previous Notifications�
                             </a>
                         </li>
                     </ul>
                 </li>

                 <li class="nav nav-item dropdown no-arrow mx-1">
                     <span class="nav-link dropdown-toggle" href="javascript:;" id="messagesDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="Help">
                         <i class="fas fa-question-circle"></i>
                         <!-- Counter - Messages -->
                         <span class="badge badge-danger badge-counter badge-counter" id="badge_value"></span>
                     </span>
                     <!-- Dropdown - Messages -->
                     <ul class="dropdown-menu dropdown-list dropdown-menu-lg-right shadow animated--grow-in"
                         aria-labelledby="navbarDropdown">
                         <li class="dropdown-submenu">
                             <h6 class="dropdown-header">Help</h6>
                             <span class="notification-help-menu"></span>
                             <a class="dropdown-item text-center small text-gray-500" title="View all"
                                href="{{ route('posts.getHullPlanNews') }}">View All...
                             </a>
                         </li>
                     </ul>
                 </li>
             @endif--}}
            <li class="nav-item dropdown {{ request()->is('users/editprofile*') || request()->is('company*') ? 'active' : '' }}">
                <span id="navbarDropdown" class="nav-link dropdown-toggle" href="javascript:;" role="button"
                      data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                    {{ Auth::user()->name }}</span>
                <ul class="dropdown-menu dropdown-menu-lg-right" aria-labelledby="navbarDropdown">
                    <li class="dropdown-submenu">
                        @if (!Auth::guest() && Auth::user()->parent_company == 0 && Auth::user()->hasRole('Dealer'))
                            <a class="dropdown-item" href="{{ route('user.companyindex') }}">Sub Accounts</a>
                        @endif
                    </li>

                    @if(in_array('edit-profile',$allowedpermissions))
                        <li class="dropdown-submenu"><a class="dropdown-item" id="edit-item-profile"
                                                        href="/users/editprofile/{{Auth::user()->id}}">Edit
                                Profile</a></li>
                    @endif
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


            @endguest
            </ul>
        </div>
    </div>
</div>


<style>
@media only screen and (max-width: 1600px) {
/* default state */
.submenu-icon {
    float: right;
    transition: transform 0.3s ease;
}

/* when menu is open */
.dropdown.show > .dropdown-toggle .submenu-icon,
.dropdown-submenu.show > .dropdown-item .submenu-icon {
    transform: rotate(90deg);
}
.dropdown-submenu.show .submenu-icon:before {
    content: "\f107"; /* fa-angle-down */
}
.submenu-icon {
    float: right;
    transition: transform 0.3s ease;
}

.dropdown-submenu.show > .dropdown-item .submenu-icon {
    transform: rotate(90deg);
}

.dropdown-submenu > .dropdown-menu {
    display: none;
}

.dropdown-submenu.show > .dropdown-menu {
    display: block;
}
/* Dropdown submenu visible when parent has .show */
/* Hide dropdown menu by default */
.nav-item.dropdown .dropdown-menu {
    display: none;
    opacity: 0;
    transform: translateY(-10px); /* start slightly above */
    transition: all 0.3s ease;
}

/* Show dropdown menu when parent has .show */
.nav-item.dropdown.show .dropdown-menu {
    display: block;
    opacity: 1;
    transform: translateY(0); /* slide-down effect */
    transition: all 0.3s ease;
}

.navbar-nav li:hover > ul.dropdown-menu {
    display: none;
}
/*************************/
.dropdown-submenu ul {
    display: none !important;
}

.dropdown-submenu.show ul   {
    display: block !important;
}
/*************************/
.dropdown-submenu ul li.dropdown-submenu ul{
    display: none !important;
}

.dropdown-submenu ul li.dropdown-submenu.show ul   {
    display: block !important;
}
/*************************/
.dropdown-submenu ul li.dropdown-submenu ul li.dropdown-submenu ul{
    display: none !important;
}

.dropdown-submenu ul li.dropdown-submenu.show ul li.dropdown-submenu.show ul    {
    display: block !important;
}
/*************************/
#navbarSupportedContent .dropdown.show .dropdown-menu.show {
    margin-top: 35px;
    background: #fff;
}
}
</style>

<script>
function mobileSubmenu() {

    if (window.innerWidth <= 1600) {

        document.querySelectorAll('.dropdown-submenu > .menu-icon').forEach(menuIcon => {
            menuIcon.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();

                this.parentElement.classList.toggle('show');
            };
        });

    }
}

mobileSubmenu();
window.addEventListener('resize', mobileSubmenu);
</script>

















