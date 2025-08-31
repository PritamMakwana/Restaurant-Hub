@php
    $prefix = Request::route()->getPrefix();
    $route = Route::current()->getName();

@endphp



<nav class="navbar navbar-expand-lg navbar-dark bg-default fixed-top" id="mainNav">
    <a class="navbar-brand" href="{{ route('seller.dashboard') }}"><img src="{{ asset('assets/img/logo_web.png') }}"
            alt="" width="250" height="40"></a>
    <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse"
        data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>



    <!-- ///////////////// SIDE NAVBAR //////////////////////////////////  -->


    <div class="collapse navbar-collapse" id="navbarResponsive">
        <ul class="navbar-nav navbar-sidenav" id="exampleAccordion">
            <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Dashboard">
                <a class="nav-link" href="{{ route('restaurant-representatives.dashboard') }}">
                    <i class="fa fa-fw fa-dashboard"></i>
                    <span class="nav-link-text">Dashboard</span>
                </a>
            </li>

            <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Manage Orders">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#manageorder">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Manage Orders</span>
                </a>
                <ul class="sidenav-second-level collapse" id="manageorder">
                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Orders Page">
                        <a class="nav-link" href="{{ route('seller.manage.orders') }}">
                            <i class="fa fa-fw fa-shopping-basket"></i>
                            <span class="nav-link-text">Orders Page</span>
                        </a>
                    </li>

                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Orders Page">
                        <a class="nav-link" href="{{ route('seller.showorder.fordelete') }}">
                            <i class="fa fa-fw fa-shopping-basket"></i>
                            <span class="nav-link-text">Delete Orders Page</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Configuration">
                <a class="nav-link" href="{{ route('seller.dashboard.configuration') }}">
                    <i class="fa fa-fw fa-sliders"></i>
                    <span class="nav-link-text">Configuration</span>
                </a>
            </li>


            <!-- ========================== Restaurant Manage ======================================== -->

            <li class="nav-item {{ $prefix == '/restaurant' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Restaurant Manage">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseMylistings1">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Restaurant Manage</span>
                </a>
                <ul class="sidenav-second-level collapse" id="collapseMylistings1">

                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Reviews">
                        <a class="nav-link" href=" {{ route('seller.dashboard.restaurant') }}">
                            <i class="fa fa-fw fa-star"></i>
                            <span class="nav-link-text">Restaurant Details</span>
                        </a>
                    </li>

                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Reviews">
                        <a class="nav-link" href=" {{ route('seller.dashboard.restaurant_edit') }}">
                            <i class="fa fa-fw fa-star"></i>
                            <span class="nav-link-text">Edit Restaurant</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- ========================================Add Restaurant Ends  ======================================================== -->



            <!-- ========================================= Category Manage =========================================== -->

            <li class="nav-item {{ $prefix == '/restaurant' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Restaurant Manage">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseMylistings2">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Category Manage</span>
                </a>
                <ul class="sidenav-second-level collapse" id="collapseMylistings2">

                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="seller menu">
                        <a class="nav-link" href="{{ route('seller.dashboard.category') }}">
                            <i class="fa fa-fw fa-star"></i>
                            <span class="nav-link-text">Add Category </span>
                        </a>
                    </li>

                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Reviews">
                        <a class="nav-link" href=" {{ route('seller.dashboard.category') }}">
                            <i class="fa fa-fw fa-star"></i>
                            <span class="nav-link-text">Edit Category </span>
                        </a>
                    </li>
                </ul>
            </li>




            <!--  ================================ Product Manage ============================================== -->
            <li class="nav-item {{ $prefix == '/restaurant' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Restaurant Manage">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse"
                    href="#productcollapsedListing">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Product Manage</span>
                </a>
                <ul class="sidenav-second-level collapse" id="productcollapsedListing">

                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="seller menu">
                        <a class="nav-link" href="{{ route('seller.dashboard.product') }}">
                            <i class="fa fa-fw fa-star"></i>
                            <span class="nav-link-text">Product Manage</span>
                        </a>
                    </li>
                </ul>
            </li>



            <!-- ========================== Wallet Manage ======================================== -->


            <li class="nav-item {{ $prefix == '/wallet' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Wallet Manage">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseWalletManage">
                    <i class="fa fa-fw fa-money"></i>
                    <span class="nav-link-text">Wallet Manage</span>
                </a>
                <ul class="sidenav-second-level collapse" id="collapseWalletManage">

                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="seller menu">
                        <a class="nav-link" href="{{ route('seller.bank') }}">
                            <i class="fa fa-fw fa-bank"></i>
                            <span class="nav-link-text">Bank Details</span>
                        </a>
                    </li>

                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="seller menu">
                        <a class="nav-link" href="{{ route('seller.wallet') }}">
                            <i class="fa fa-fw fa-money"></i>
                            <span class="nav-link-text">Wallet Details</span>
                        </a>
                    </li>

                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Reviews">
                        <a class="nav-link" href=" {{ route('seller.payouts') }}">
                            <i class="fa fa-fw fa-star"></i>
                            <span class="nav-link-text">Payout Details</span>
                        </a>
                    </li>
                </ul>
            </li>



            <li class="nav-item {{ $prefix == '/mollie' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Restaurant Manage">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#mollie-manage">
                    <i class="fa fa-fw fa-money"></i>
                    <span class="nav-link-text">Mollie Manage</span>
                </a>
                <ul class="sidenav-second-level collapse" id="mollie-manage">

                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="seller menu">
                        <a class="nav-link" href="{{ route('seller.mollie.index') }}">
                            <i class="fa fa-fw fa-user"></i>
                            <span class="nav-link-text">Connect Mollie</span>
                        </a>
                    </li>
                    <li class="nav-item" data-toggle="tooltip" data-placement="right" title="seller menu">
                        <a class="nav-link" href="{{ route('seller.manage.mollie') }}">
                            <i class="fa fa-fw fa-user"></i>
                            <span class="nav-link-text">Mollie Payment</span>
                        </a>
                    </li>
                </ul>
            </li>



            <li class="nav-item" data-toggle="tooltip" data-placement="right" title="My profile">
                <a class="nav-link" href="{{ route('seller.profile') }}">
                    <i class="fa fa-fw fa-user"></i>
                    <span class="nav-link-text">My Profile</span>
                </a>
            </li>


            <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Components">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseComponents">
                    <i class="fa fa-fw fa-gear"></i>
                    <span class="nav-link-text">Components</span>
                </a>
                <ul class="sidenav-second-level collapse" id="collapseComponents">
                    <li>
                        <a href="{{ route('seller.dashboard') }}">Charts</a>
                    </li>
                    <li>
                        <a href="{{ route('seller.dashboard') }}">Tables</a>
                    </li>
                </ul>
            </li>
        </ul>
        <ul class="navbar-nav sidenav-toggler">
            <li class="nav-item">
                <a class="nav-link text-center" id="sidenavToggler">
                    <i class="fa fa-fw fa-angle-left"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle mr-lg-2" id="messagesDropdown" href="#"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-envelope"></i>
                    <span class="d-lg-none">Messages
                        <span class="badge badge-pill badge-primary">12 New</span>
                    </span>
                    <span class="indicator text-primary d-none d-lg-block">
                        <i class="fa fa-fw fa-circle"></i>
                    </span>
                </a>
                <div class="dropdown-menu" aria-labelledby="messagesDropdown">
                    <h6 class="dropdown-header">New Messages:</h6>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">
                        <strong>David Miller</strong>
                        <span class="small float-right text-muted">11:21 AM</span>
                        <div class="dropdown-message small">Hey there! This new version of SB Admin is pretty awesome!
                            These messages clip off when they reach the end of the box so they don't overflow over to
                            the sides!</div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">
                        <strong>Jane Smith</strong>
                        <span class="small float-right text-muted">11:21 AM</span>
                        <div class="dropdown-message small">I was wondering if you could meet for an appointment at
                            3:00 instead of 4:00. Thanks!</div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">
                        <strong>John Doe</strong>
                        <span class="small float-right text-muted">11:21 AM</span>
                        <div class="dropdown-message small">I've sent the final files over to you for review. When
                            you're able to sign off of them let me know and we can discuss distribution.</div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item small" href="#">View all messages</a>
                </div>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle mr-lg-2" id="alertsDropdown" href="#"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-bell"></i>
                    <span class="d-lg-none">Alerts
                        <span class="badge badge-pill badge-warning">6 New</span>
                    </span>
                    <span class="indicator text-warning d-none d-lg-block">
                        <i class="fa fa-fw fa-circle"></i>
                    </span>
                </a>
                <div class="dropdown-menu" aria-labelledby="alertsDropdown">
                    <h6 class="dropdown-header">New Alerts:</h6>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">
                        <span class="text-success">
                            <strong>
                                <i class="fa fa-long-arrow-up fa-fw"></i>Status Update</strong>
                        </span>
                        <span class="small float-right text-muted">11:21 AM</span>
                        <div class="dropdown-message small">This is an automated server response message. All systems
                            are online.</div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">
                        <span class="text-danger">
                            <strong>
                                <i class="fa fa-long-arrow-down fa-fw"></i>Status Update</strong>
                        </span>
                        <span class="small float-right text-muted">11:21 AM</span>
                        <div class="dropdown-message small">This is an automated server response message. All systems
                            are online.</div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">
                        <span class="text-success">
                            <strong>
                                <i class="fa fa-long-arrow-up fa-fw"></i>Status Update</strong>
                        </span>
                        <span class="small float-right text-muted">11:21 AM</span>
                        <div class="dropdown-message small">This is an automated server response message. All systems
                            are online.</div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item small" href="#">View all alerts</a>
                </div>
            </li>
            <li class="nav-item">
                <form class="form-inline my-2 my-lg-0 mr-lg-2">
                    <div class="input-group">
                        <input class="form-control search-top" type="text" placeholder="Search for...">
                        <span class="input-group-btn">
                            <button class="btn btn-primary" type="button">
                                <i class="fa fa-search"></i>
                            </button>
                        </span>
                    </div>
                </form>
            </li>

            <li class="nav-item">
                <div style="top-margin:500px">
                    <p style="color:#e9ecef">{{ Auth::guard('seller')->user()->name }}</p>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-toggle="modal" data-target="#exampleModal"
                    href="{{ route('seller.logout') }}"><i class="fa fa-fw fa-sign-out"></i>Logout</a>
            </li>
        </ul>
    </div>
</nav>
