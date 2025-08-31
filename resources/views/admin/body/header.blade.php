@php
    $prefix = Request::route()->getPrefix();
    $route = Route::current()->getName();

    $footerdetail1 = App\Models\FooterDetails::find(1);

@endphp



<nav class="navbar navbar-expand-lg navbar-dark bg-default fixed-top" id="mainNav">
    <a class="navbar-brand" href="{{ url('admin/dashboard') }}"><img src="{{ asset($footerdetail1->platform_logo) }}"
            width="320" height="80" alt="" class="logo_normal"></a>
    <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse"
        data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false"
        aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarResponsive">

        <!-- ================================== Sidebar Begins =================================================== -->

        <ul class="navbar-nav navbar-sidenav" id="exampleAccordion">
            @haveaccess('admin.dashboard')
                <li class="nav-item {{ $route == 'dashboard' ? 'active' : '' }}" data-toggle="tooltip"
                    data-placement="right" title="Dashboard">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
                        <i class="fa fa-fw fa-dashboard"></i>
                        <span class="nav-link-text">Dashboard</span>
                    </a>
                </li>
            @endhaveaccess
            @haveaccess('admin.configurations')
                <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Configurations">
                    <a class="nav-link" href="{{ route('admin.configurations') }}">
                        <i class="fa fa-gear"></i>
                        <span class="nav-link-text">Configurations</span>
                    </a>
                </li>
            @endhaveaccess
            <!-- >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>  Manage Orders >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>> -->

            @haveaccess('admin.manage.orders')
                <li class="nav-item {{ $prefix == '/orders' ? 'active' : '' }} " data-toggle="tooltip"
                    data-placement="right" title="Manage Orders">
                    <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#manageorder">
                        <i class="fa fa-fw fa-list"></i>
                        <span class="nav-link-text">Manage Orders</span>
                    </a>
                    <ul class="sidenav-second-level collapse" id="manageorder">
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Orders Page">
                            <a class="nav-link" href="{{ route('admin.manage.orders') }}">
                                <i class="fa fa-fw fa-shopping-basket"></i>
                                <span class="nav-link-text">Orders Page</span>
                            </a>
                        </li>

                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Edit Order">
                            <a class="nav-link" href="{{ route('admin.manage.orders') }}">
                                <i class="fa fa-fw fa-pencil"></i>
                                <span class="nav-link-text">Edit Order</span>
                            </a>
                        </li>

                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Orders Page">
                            <a class="nav-link" href="{{ route('admin.showorder.fordelete') }}">
                                <i class="fa fa-fw fa-shopping-basket"></i>
                                <span class="nav-link-text">Delete Orders Page</span>
                            </a>
                        </li>

                    </ul>
                </li>
            @endhaveaccess


            <!-- ====================== Header & Footer Components Changes ============================== -->

            <li class="nav-item {{ $prefix == '/headerfooter' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Change Header and Footer">

                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseMylistings3">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Change Header & Footer</span>
                </a>
                <ul class="sidenav-second-level collapse" id="collapseMylistings3">
                    @haveaccess('addheaderfooter.page')
                        <li>
                            <a href="{{ route('addheaderfooter.page') }}">
                                <i class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">Add Header & Footer</a>
                        </li>
                    @endhaveaccess

                    @haveaccess('headerfooter.view')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Veiw Header Footer">
                            <a class="nav-link" href="{{ route('headerfooter.view') }}">
                                <i class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">Edit Header Footer</span>
                            </a>
                        </li>
                    @endhaveaccess
                </ul>
            </li>


            <!-- ========================================Menu Main Slid Begins  ======================================================== -->



            <li class="nav-item {{ $prefix == '/slider' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Main Slider">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#slidermanage">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Manage Main Slider</span>
                </a>
                <ul class="sidenav-second-level collapse" id="slidermanage">
                    @haveaccess('view-mainslider')
                        <li>
                            <a href="{{ route('view-mainslider') }}">Add Main Slider <span
                                    class="badge badge-pill badge-success"></span></a>
                        </li>
                    @endhaveaccess
                    @haveaccess('view-mainslider')
                        <li>
                            <a href="{{ route('view-mainslider') }}">View Slider <span
                                    class="badge badge-pill badge-danger"></span></a>
                        </li>
                    @endhaveaccess
                </ul>
            </li>

            <!-- =============================================== Sellers List Begins ========================================== -->

            <li class="nav-item {{ $prefix == '/sellers' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Seller Lists">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#sellermanage">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Manage Sellers</span>
                </a>
                <ul class="sidenav-second-level collapse" id="sellermanage">
                    @haveaccess('sellerlist')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right"
                            title="Seller List (Merchant Lists)">
                            <a class="nav-link" href="{{ route('sellerlist') }}">
                                <i class="fa fa-fw fa-heart"></i>
                                <span class="nav-link-text">Seller(Merchant) List</span>
                            </a>
                        </li>
                    @endhaveaccess

                    @haveaccess('newrequest.sellerlist')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right"
                            title="Seller List (Merchant Lists)">
                            <a class="nav-link" href="{{ route('newrequest.sellerlist') }}">
                                <i class="fa fa-fw fa-heart"></i>
                                <span class="nav-link-text">Requested New Seller List</span>
                            </a>
                        </li>
                    @endhaveaccess

                    @haveaccess('sellerlist')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right"
                            title="Seller List (Merchant Lists)">
                            <a class="nav-link" href="{{ route('sellerlist') }}">
                                <i class="fa fa-fw fa-heart"></i>
                                <span class="nav-link-text">Manage Seller Settings</span>
                            </a>
                        </li>
                    @endhaveaccess

                    @haveaccess('admin.payouts')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right"
                            title="Seller List (Merchant Lists)">
                            <a class="nav-link" href="{{ route('admin.payouts') }}">
                                <i class="fa fa-fw fa-heart"></i>
                                <span class="nav-link-text">Manage Seller Payouts</span>
                            </a>
                        </li>
                    @endhaveaccess

                    @haveaccess('importseller')
                        <li>
                            <a href="{{ route('importseller') }}"><i class="fa fa-fw fa-plus-circle"></i>Import /
                                Export
                                Category <span class="badge badge-pill badge-danger"></span></a>
                        </li>
                    @endhaveaccess


                </ul>
            </li>
            <!-- =============================================== Food Category Ends ========================================== -->

            @haveaccess('view-foodcategory')
                <li class="nav-item {{ $prefix == '/foodcategory' ? 'active' : '' }}" data-toggle="tooltip"
                    data-placement="right" title="Food Category">
                    <a class="nav-link" href="{{ route('view-foodcategory') }}">
                        <i class="fa fa-fw fa-heart"></i>
                        <span class="nav-link-text">Add & View Food Category</span>
                    </a>
                </li>
            @endhaveaccess

            <!-- =============================================== Food Category Ends ========================================== -->

            <!-- =============================================== Add City Post Codes ========================================== -->
            <li class="nav-item {{ $prefix == '/postcode' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Restaurant Manage">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseMylistings1">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Add City & Postcode</span>
                </a>
                <ul class="sidenav-second-level collapse" id="collapseMylistings1">
                    @haveaccess('view-citypostcode')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="View City & Postcode">
                            <a class="nav-link" href="{{ route('view-citypostcode') }}">
                                <i class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">Add City & Postcode</span>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('view-citypostcode')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="View City & Postcode">
                            <a class="nav-link" href="{{ route('view-citypostcode') }}">
                                <i class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">View City & Postcode</span>
                            </a>
                        </li>
                    @endhaveaccess

                </ul>
            </li>

            <!-- =============================================== Add Restaurant Begins ========================================== -->


            <li class="nav-item {{ $prefix == '/restaurant' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Restaurant Manage">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseMylistings1">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Restaurant Manage</span>
                </a>
                <ul class="sidenav-second-level collapse" id="collapseMylistings1">
                    @haveaccess('add.restaurant')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Add listing">
                            <a class="nav-link" href="{{ route('add.restaurant') }}">
                                <i class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">Add Restaurant</span>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('all.restaurant')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Veiw Restaurants">
                            <a class="nav-link" href="{{ route('all.restaurant') }}">
                                <i class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">View Restaurant</span>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('add.open')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Veiw Restaurants">
                            <a class="nav-link" href="{{ route('add.open') }}">
                                <i class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">Openings Hour Setup</span>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('view.openinghours')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Openinghours view">
                            <a class="nav-link" href="{{ route('view.openinghours') }}">
                                <i class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">Openings Hour View</span>
                            </a>
                        </li>
                    @endhaveaccess

                    @haveaccess('importrestaurant')
                        <li>
                            <a href="{{ route('importrestaurant') }}"><i class="fa fa-fw fa-plus-circle"></i>Import /
                                Export Restaurant <span class="badge badge-pill badge-danger"></span></a>
                        </li>
                    @endhaveaccess


                    @haveaccess('importopeninghours')
                        <li>
                            <a href="{{ route('importopeninghours') }}"><i class="fa fa-fw fa-plus-circle"></i>Import /
                                Export Openinghours <span class="badge badge-pill badge-danger"></span></a>
                        </li>
                    @endhaveaccess






                    @haveaccess('view.deliverypostcode')
                        <li class="nav-item {{ $prefix == '/deliverypostcodearea' ? 'active' : '' }} "
                            data-toggle="tooltip" data-placement="right" title="Manage Cupons">
                            <a class="nav-link" href="{{ route('view.deliverypostcode') }}"> <i
                                    class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">Delivery Postcode</span>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('importdeliverypostcode')
                        <li class="nav-item {{ $prefix == '/deliverypostcodearea' ? 'active' : '' }} "
                            data-toggle="tooltip" data-placement="right" title="deliverypostcodes">
                            <a class="nav-link" href="{{ route('importdeliverypostcode') }}"> <i
                                    class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">Import/Export Delivery Postcodes</span>
                            </a>
                        </li>
                    @endhaveaccess
                </ul>
            </li>

            <!-- ========================================Add Restaurant Ends  ======================================================== -->


            <!-- ========================================Menu Management Begins  ======================================================== -->


            <li class="nav-item {{ $prefix == '/category' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="My listings">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#Mylistings">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Category Manage</span>
                </a>
                <ul class="sidenav-second-level collapse" id="Mylistings">
                    @haveaccess('view.category')
                        <li>
                            <a href="{{ route('view.category') }}">Category <span
                                    class="badge badge-pill badge-primary"></span></a>
                        </li>
                    @endhaveaccess
                    @haveaccess('view.subcategory')
                        <li>
                            <a href="{{ route('view.subcategory') }}">Sub Category <span
                                    class="badge badge-pill badge-primary"></span></a>
                        </li>
                    @endhaveaccess
                    @haveaccess('all.subsubcategory')
                        <li>
                            <a href="{{ route('all.subsubcategory') }}">AllSub -> Sub Category <span
                                    class="badge badge-pill badge-primary"></span></a>
                        </li>
                    @endhaveaccess
                    @haveaccess('importcategory')
                        <li>
                            <a href="{{ route('importcategory') }}"><i class="fa fa-fw fa-plus-circle"></i>Import /
                                Export
                                Category <span class="badge badge-pill badge-danger"></span></a>
                        </li>
                    @endhaveaccess
                </ul>
            </li>

            <!-- ========================================Product Management Begins  ======================================================== -->


            <li class="nav-item {{ $prefix == '/product' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="My listings">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#productmanage">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Product Manage</span>
                </a>
                <ul class="sidenav-second-level collapse" id="productmanage">
                    @haveaccess('addproduct')
                        <li>
                            <a href="{{ route('addproduct') }}">Add Products <span
                                    class="badge badge-pill badge-success"></span></a>
                        </li>
                    @endhaveaccess
                    @haveaccess('viewproducts')
                        <li>
                            <a href="{{ route('viewproducts') }}">View Products <span
                                    class="badge badge-pill badge-danger"></span></a>
                        </li>
                    @endhaveaccess
                    @haveaccess('importproduct')
                        <li>
                            <a href="{{ route('importproduct') }}">Import / Export Products <span
                                    class="badge badge-pill badge-danger"></span></a>
                        </li>
                    @endhaveaccess
                </ul>
            </li>

            <!-- =================== Manage Mollie =================================================== -->
            @haveaccess('admin.manage.mollie')
                <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Reviews">
                    <a class="nav-link" href="{{ route('admin.manage.mollie') }}">
                        <i class="fa fa-fw fa-money"></i>
                        <span class="nav-link-text">Manage Mollie</span>
                    </a>
                </li>
            @endhaveaccess

            <!-- =================== Manage Stripe =================================================== -->
            @haveaccess('admin.manage.stripe')
                <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Reviews">
                    <a class="nav-link" href="{{ route('admin.manage.stripe') }}">
                        <i class="fa fa-fw fa-money"></i>
                        <span class="nav-link-text">Manage Stripe</span>
                    </a>
                </li>
            @endhaveaccess

            <!--  ===================================Coupon Manage  =================================== -->

            <li class="nav-item {{ $prefix == '/cupons' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Manage Cupons">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#managecupon">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Manage Cupons</span>
                </a>
                <ul class="sidenav-second-level collapse" id="managecupon">
                    @haveaccess('admin.promotions')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Promotions">
                            <a class="nav-link" href="{{ route('admin.promotions') }}">
                                <i class="fa fa-fire"></i>
                                <span class="nav-link-text">Promotions</span>
                            </a>
                        </li>
                    @endhaveaccess
                </ul>
            </li>

            <!-- =================== Manage gift card =================================================== -->
            <li class="nav-item {{ $prefix == 'gift-card' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Gift Card">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#managegiftcard">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Gift Card</span>
                </a>
                <ul class="sidenav-second-level collapse" id="managegiftcard">
                    @haveaccess('admin.gift.card.view')
                        <li class="nav-item {{ $prefix == '/gift-card' ? 'active' : '' }} " data-toggle="tooltip"
                            data-placement="right" title="Gift Card">
                            <a class="nav-link" href="{{ route('admin.gift.card.view') }}"> <i
                                    class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">Manage Gift Card</span>
                            </a>
                        </li>
                    @endhaveaccess
                </ul>
            </li>


            <!-- =================== Manage Referrals =================================================== -->
            <li class="nav-item {{ $prefix == 'referral' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Manage Referrals">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#managereferral">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">Manage Referrals</span>
                </a>


                <ul class="sidenav-second-level collapse" id="managereferral">
                    @haveaccess('admin.referral.code.view')
                        <li class="nav-item {{ $prefix == '/referral' ? 'active' : '' }} " data-toggle="tooltip"
                            data-placement="right" title="Set Commissions">
                            <a class="nav-link" href="{{ route('admin.referral.code.view') }}">
                                <i class="fa fa-fw fa-money"></i>
                                <span class="nav-link-text">Set Commissions</span>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('referral.checkout')
                        <li class="nav-item {{ $prefix == '/referral' ? 'active' : '' }} " data-toggle="tooltip"
                            data-placement="right" title="Referral Code">
                            <a class="nav-link" href="{{ route('referral.checkout') }}"> <i
                                    class="fa fa-fw fa-plus-circle"></i>
                                <span class="nav-link-text">Referal Checkout</span>
                            </a>
                        </li>
                    @endhaveaccess
                </ul>
            </li>

            <!-- =================== Rider ===========================================================  -->

            <li class="nav-item {{ $prefix == 'rider' ? 'active' : '' }} " data-toggle="tooltip"
                data-placement="right" title="Rider">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#rider">
                    <i class="fa fa-fw fa-motorcycle"></i>
                    <span class="nav-link-text">Rider</span>
                </a>
                <ul class="sidenav-second-level collapse" id="rider">
                    @haveaccess('admin.riders')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Reviews">
                            <a class="nav-link" href="{{ route('admin.riders') }}">
                                <i class="fa fa-fw fa-list"></i>
                                <span class="nav-link-text">Riders</span>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('admin.riders.wallet')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Rider Wallet">
                            <a class="nav-link" href="{{ route('admin.riders.wallet') }}">
                                <i class="fa fa-fw fa-money"></i>
                                <span class="nav-link-text">Riders Wallet</span>
                            </a>
                        </li>
                    @endhaveaccess
                    @haveaccess('admin.riders.commission')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Rider Wallet">
                            <a class="nav-link" href="{{ route('admin.riders.commission') }}">
                                <i class="fa fa-fw fa-money"></i>
                                <span class="nav-link-text">Set Rider Commission</span>
                            </a>
                        </li>
                    @endhaveaccess

                    {{-- referral code --}}
                    @haveaccess('admin.riders.commission.histories')
                        <li class="nav-item" data-toggle="tooltip" data-placement="right"
                            title="Rider Commisison Histories">
                            <a class="nav-link" href="{{ route('admin.riders.commission.histories') }}">
                                <i class="fa fa-fw fa-database"></i>
                                <span class="nav-link-text">Rider Commisison Histories</span>
                            </a>
                        </li>
                    @endhaveaccess
                </ul>
            </li>


            <li class="nav-item {{ $prefix == '/admin/restaurant-representative' ? 'active' : '' }} "
                data-toggle="tooltip" data-placement="right" title="restaurant-representative">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse"
                    href="#restaurant-representative">
                    <i class="fa fa-fw fa-users"></i>
                    <span class="nav-link-text">Restaurant Representative</span>
                </a>
                <ul class="sidenav-second-level collapse" id="restaurant-representative">
                    <li class="nav-item" data-toggle="tooltip" data-placement="right"
                        title="Restaurant Representative">
                        <a class="nav-link" href="{{ route('admin.restaurant.representative') }}">
                            <i class="fa fa-fw fa-list"></i>
                            <span class="nav-link-text">List</span>
                        </a>
                    </li>
                    <li class="nav-item" data-toggle="tooltip" data-placement="right"
                        title="Restaurant Representative">
                        <a class="nav-link" href="{{ route('admin.restaurant.representative.setting') }}">
                            <i class="fa fa-fw fa-list"></i>
                            <span class="nav-link-text">Setting</span>
                        </a>
                    </li>
                </ul>
            </li>


            <!-- =============================================== Delivery charges Ends ========================================== -->

            <!-- =================== Review Changes ===========================================================  -->
            @haveaccess('admin.manage.restaurant.reviews')
                <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Reviews">
                    <a class="nav-link" href="{{ route('admin.manage.restaurant.reviews') }}">
                        <i class="fa fa-fw fa-star"></i>
                        <span class="nav-link-text">Reviews</span>
                    </a>
                </li>
            @endhaveaccess

            <!-- =================== Printer Management ===========================================================  -->

            @haveaccess('admin.manage.printer')
                <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Printer Page">
                    <a class="nav-link" href="{{ route('admin.manage.printer') }}">
                        <i class="fa fa-fw fa-pencil"></i>
                        <span class="nav-link-text">Printer</span>
                    </a>
                </li>
            @endhaveaccess

            <!-- =================== Roles Management ===========================================================  -->
            @haveaccess('all.roles.view')
                <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Roles Page">
                    <a class="nav-link" href="{{ route('all.roles.view') }}">
                        <i class="fa fa-fw fa-users"></i>
                        <span class="nav-link-text">Users</span>
                    </a>
                </li>
            @endhaveaccess
            <!-- =================== Role Permission Management ===========================================================  -->
            @haveaccess('role.permission.view')
                <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Roles Page">
                    <a class="nav-link" href="{{ route('role.permission.view') }}">
                        <i class="fa fa-fw fa-users"></i>
                        <span class="nav-link-text">Role Permission</span>
                    </a>
                </li>
            @endhaveaccess
            <!-- =============================================== Users Nanagement List Begins ========================================== -->

            <li class="nav-item" data-toggle="tooltip" data-placement="right" title="Seller List (Merchant Lists)">
                <a class="nav-link" href="{{ route('customerlist') }}">
                    <i class="fa fa-fw fa-heart"></i>
                    <span class="nav-link-text">Users List (Customer List)</span>
                </a>
            </li>


            <!-- =============================================== Users Nanagement List Ends ========================================== -->
            <ul class="sidenav-second-level collapse" id="collapseComponents">
                <li>
                    <a href="charts.html">Charts</a>
                </li>
                <li>
                    <a href="tables.html">Tables</a>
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



        <!-- ================================== Sidebar Ends =================================================== -->


        <!-- /////////////////////////////////////// TOP RIGHT SIDE BEGLIN ///////////////////////////////// -->


        <!-- /////////////////////////////////////// TOP RIGHT SIDE BEGLIN ///////////////////////////////// -->

        <ul class="navbar-nav ml-auto">

            <li class="nav-item">
                <div style="top-margin:500px">
                    <form class="form-inline my-2 my-lg-0 mr-lg-3">
                        <div class="input-group">
                            <input class="form-control search-top" type="text" placeholder="Search for...">
                            <span class="input-group-btn">
                                <button class="btn btn-primary" type="button">
                                    <i class="fa fa-search"></i>
                                </button>
                            </span>
                        </div>
                    </form>
                </div>
            </li>




            <li class="nav-item dropdown" title="Message">
                <a class="nav-link dropdown-toggle mr-lg-3" id="messagesDropdown" href="#"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <h3><i class="fa fa-fw fa-envelope" style="color:#e9ecef"></i></h3>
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

            <li class="nav-item dropdown" title="Alerts">
                <a class="nav-link dropdown-toggle mr-lg-3" id="alertsDropdown" href="#"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <h3><i class="fa fa-fw fa-bell" style="color:#e9ecef"></i></h3>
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

            <!-- ============================================== Bookings ================================================== -->

            <li class="nav-item" data-toggle="tooltip" data-placement="right" title=""
                data-original-title="Bookings">
                <a class="nav-link" href="bookings.html">
                    <i class="fa fa-fw fa-calendar-check-o"></i>
                    <span class="nav-link-text">Bookings <span class="badge badge-pill badge-primary">6
                            New</span></span>
                </a>
            </li>

            <!-- ============================================== My Listing Begins ================================================== -->
            <li class="nav-item" data-toggle="tooltip" data-placement="right" title="My listings">
                <a class="nav-link nav-link-collapse collapsed" data-toggle="collapse" href="#collapseMylistings">
                    <i class="fa fa-fw fa-list"></i>
                    <span class="nav-link-text">My listings</span>
                </a>
                <ul class="sidenav-second-level collapse" id="collapseMylistings">
                    <li>
                        <a href="listings.html">Pending <span class="badge badge-pill badge-primary">6</span></a>
                    </li>
                    <li>
                        <a href="listings.html">Active <span class="badge badge-pill badge-success">6</span></a>
                    </li>
                    <li>
                        <a href="listings.html">Expired <span class="badge badge-pill badge-danger">6</span></a>
                    </li>
                </ul>
            </li>


            <!-- ////////////////// Profile Update /////////////////////// -->

            <li class="nav-item dropdown" title="User Profile">
                <a class="nav-link dropdown-toggle mr-lg-2" id="alertsDropdown" href="#"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <h2><i class="bi bi-person-circle" style="color:#e9ecef"></i></h2>

                    <span class="d-lg-none">Admin Manage
                        <span class="badge badge-pill badge-warning">6 New</span>
                    </span>

                    <span class="indicator text-warning d-none d-lg-block">
                        <i class="fa fa-fw fa-circle"></i>
                    </span>
                </a>


                <div class="dropdown-menu" aria-labelledby="alertsDropdown">
                    <h2 class="dropdown-header">Admin Manager</h2>
                    <div class="dropdown-divider"></div>
                    @haveaccess('admin.profile')
                        <a class="dropdown-item" href="{{ route('admin.profile') }}">
                            <span class="text-success">
                                <strong>
                                    <i class="bi bi-person-plus-fill"></>></i>Admin Profile</strong>
                            </span>
                        </a>
                    @endhaveaccess

                    <div class="dropdown-divider"></div>
                    @haveaccess('adminpassword.change')
                        <a class="dropdown-item" href="{{ route('adminpassword.change') }}">
                            <span class="text-danger">
                                <strong>
                                    <i class="fa fa-long-arrow-down fa-fw"></i>Change Admin Password</strong>
                            </span>
                        </a>
                    @endhaveaccess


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

            <!-- ////////////////////////// Profile Update Ends ////////////////////////////////// -->


            <li class="nav-item">
                <div style="top-margin:500px">
                    <p style="color:#e9ecef">{{ Auth::guard('admin')->user()->name }}</p>
                </div>
            </li>


            <li class="nav-item" titlle="Log Out">
                @haveaccess('admin.logout')
                    <a class="nav-link" data-toggle="modal" data-target="#exampleModal"
                        href="{{ route('admin.logout') }}">
                        <h3><i class="fa fa-fw fa-sign-out" style="color:#e9ecef"></i></h3>
                    </a>
                @endhaveaccess
            </li>
        </ul>
    </div>
</nav>
