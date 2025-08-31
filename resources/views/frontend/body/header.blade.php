@php
    $footerdetail1 = App\Models\FooterDetails::find(1);
@endphp

<header class="header clearfix element_to_stick sticky mb-5">
    <div class="container">
        <div id="logo">
            <!-- <a href="{{ url('/') }}">
    <img src="{{ asset($footerdetail1->platform_logo) }}" width="280" height="65" alt="" class="logo_normal">
   </a> -->

            <a href="{{ url('/') }}">
                <img src="{{ asset($footerdetail1->platform_logo) }}" width="320" height="80" alt=""
                    class="logo_normal">
                <img src="{{ asset($footerdetail1->platform_logo) }}" width="320" height="80" alt=""
                    class="logo_sticky">
            </a>
        </div>
    </div>




    <div class="container">
        <ul id="top_menu">
            <div class="dropdown">
                <button class="dropdown-toggle cart-button mobile-d-none" type="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <i class="fa fa-shopping-cart" aria-hidden="true"></i> Cart - <span
                        class="text-white miniCartTotal">EUR 00.00</span>
                </button>
                <ul class="dropdown-menu p-3">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody id="miniCartProductsList">
                            <tr>
                                <td>Sashimi Combo (20 stuks)</td>
                                <td>5</td>
                                <td>12</td>
                                <td>Remove</td>
                            </tr>
                        </tbody>
                    </table>
                    <span class="text-black">Total: <span class="text-danger miniCartTotal">EUR 00.00</span></span>
                    <div>
                        @if (Auth::guard('web')->check())
                            <a href="{{ route('checkout') }}" class="btn btn-success float-end">Checkout</a>
                        @else
                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#userAccountModal"
                                class="btn btn-success float-end">Checkout</a>
                        @endif
                    </div>
                </ul>
            </div>
        </ul>
        <!-- /top_menu -->
        <a href="{{ url('/') }}" class="open_close">
            <i class="icon_menu"></i><span>Menu</span>
        </a>
        <nav class="main-menu">
            <div id="header_menu">
                <a href="{{ url('/') }}" class="open_close">
                    <i class="icon_close"></i><span>Menu</span>
                </a>
                <a href="{{ url('/') }}"><img src="img/logo.svg" width="140" height="35" alt=""></a>
            </div>
            <ul>
                <li class="submenu">
                    <a href="{{ url('/') }}" class="show-submenu">
                        <h6>{{ __('msg.home') }}</h6>
                    </a>
                </li>

                <li class="submenu">
                    <a href="{{ url('/') }}" class="show-submenu">
                        <h6>{{ __('msg.language') }}</h6>
                    </a>
                    <ul>
                        <li><a href="{{ url('/en') }}">English</a></li>
                        <li><a href="{{ url('/nl') }}">Dutch</a></li>
                        <li><a href="{{ url('/fr') }}">Français</a></li>
                        <li><a href="{{ url('/ru') }}">Русский</a></li>
                    </ul>
                </li>


                @php
                    $food_categories = App\Models\FoodCategory::orderBy('foodcategory', 'asc')
                        ->withCount('restaurant')
                        ->get();
                @endphp
                <li class="submenu">
                    <a href="{{ url('/') }}" class="show-submenu">
                        <h6>{{ __('msg.foodcategory') }}</h6>
                    </a>
                    <ul>
                        @foreach ($food_categories as $item)
                            <li class="d-flex justify-content-between align-items-center pe-2">
                                <a href="{{ url('all-restaurants') }}?categories[]={{ $item->id }}">
                                    @php
                                        $locale = Request::segment(1);
                                        $foodCategoryName =
                                            $item->{'food_category_name_' . $locale} ?? $item->foodcategory;
                                        echo $foodCategoryName;
                                    @endphp
                                </a>


                                <span> {{ $item->restaurant_count }}</span>
                            </li>
                        @endforeach
                        {{-- <li class="third-level"><a href="#0">Sliders - Parallax <strong>New</strong></a> --}}
                        <ul>
                            @foreach ($food_categories as $item)
                                <li><a href="{{ url('/') }}">
                                        <h6>{{ $item->foodcategory }}</h6>
                                    </a></li>
                            @endforeach
                        </ul>
                </li>
            </ul>
            </li>
            <!-- <li class="submenu">
    <a href="{{ url('product/restaurantpage/1') }}" class="show-submenu"><h6>BESTEL ONLINE</h6></a>
    </li> -->
            <li class="submenu">
                <a href="{{ route('view.giftcard') }}" class="show-submenu">
                    <h6>{{ __('msg.purchasegiftcard') }}</h6>
                </a>
            </li>

            <!-- <li class="submenu">
                <a href="" class="show-submenu">Submit a Restaurant</a>
            </li> -->

            <!-- <li class="submenu">
                <a href="{{ route('become.rider') }}" class="show-submenu">Become a Rider</a>
            </li> -->
            <!-- <li class="submenu">
     <a href="{{ route('checkout') }}" class="show-submenu">Checkout</a>
    </li> -->
            @if (!auth()->guard('web')->check())
                <li class="submenu">
                    <a href="{{ route('register') }}" class="show-submenu">
                        <h6>{{ __('msg.signup') }}</h6>
                    </a>
                </li>
                <li class="submenu">
                    <a href="{{ route('login') }}" class="show-submenu">
                        <h6>{{ __('msg.signin') }}</h6>
                    </a>
                </li>
            @else
                <li class="submenu">
                    <a href="{{ route('dashboard') }}"
                        class="show-submenu fw-bolder">{{ auth()->guard('web')->user()->name }}</a>
                </li>
            @endif
            </ul>
        </nav>
    </div>
</header>
