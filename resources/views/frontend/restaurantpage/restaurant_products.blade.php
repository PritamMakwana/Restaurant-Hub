@extends('frontend.main_master')
@push('styles')
    <link href="{{ asset('frontend/assets/css/detail-page.css') }}" rel="stylesheet">
@endpush

@php
    $footerdetail = App\Models\FooterDetails::find(1);
    $openingshours = App\Models\Openingshour::find(1);

@endphp

@section('title')
    {{ $restaurant->restaurantname }} - {{ $footerdetail->title }}
@endsection



@section('content')
    <main>
        <!--@include('frontend.restaurantpage.restaurant_banner')-->
        <div class="page_header element_to_stick" style="margin-top: 0px">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-8 col-lg-7 col-md-7 d-none d-md-block mt-2">
                        <nav aria-label="breadcrumb ps-5">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('msg.home') }}</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('grid.restaurant.page') }}">Restaurants</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $restaurant->restaurantname }}
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-xl-4 col-lg-5 col-md-5">
                        <div class="search_bar_list">
                            <input type="text" class="form-control" placeholder="{{ __('msg.search_again') }}">
                            <input type="submit" value="{{ __('msg.search') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="container margin_detail">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Horizontal Scrollable Category List for Mobile -->
                    <div class="col-12 d-lg-none">
                        <div class="category-sticky">
                            @foreach ($categories as $category)
                                <a href="#category_{{ $category['id'] }}" class="btn_1 mx-2 category-link"
                                    data-category="{{ $category['id'] }}">
                                    @php
                                        $locale = Request::segment(1);
                                        $categoryName =
                                            $category['category_name_' . $locale] ?? $category['category_name_en'];
                                        echo $categoryName;
                                    @endphp
                                </a>
                            @endforeach
                        </div>

                        {{-- <!-- Fixed Left and Right Arrows -->
                        <span class="category-scroll-left" style="cursor: pointer;">←</span> <!-- Left Arrow -->
                        <span class="category-scroll-right" style="cursor: pointer;">→</span> <!-- Right Arrow --> --}}
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-2 d-none d-lg-block">
                    <div style="margin-top: 50px; top: 80px; position: sticky;">
                        <div class="text-center">
                            <h5>Categories</h5>
                        </div>
                        @foreach ($categories as $category)
                            <a href="#category_{{ $category['id'] }}" class="btn_1 full-width mb_5 category-link"
                                data-category="{{ $category['id'] }}">
                                @php
                                    $locale = Request::segment(1);
                                    $categoryName =
                                        $category['category_name_' . $locale] ?? $category['category_name_en'];
                                    echo $categoryName;
                                @endphp
                            </a>
                        @endforeach
                    </div>
                </div>





                <div class="col-lg-6">
                    <div class="tabs_detail">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a id="tab-menu" href="#menu" class="nav-link active" data-bs-toggle="tab"
                                    role="tab">{{ __('msg.menu') }}</a>
                            </li>
                            <li class="nav-item">
                                <a id="tab-information" href="#information" class="nav-link" data-bs-toggle="tab"
                                    role="tab">{{ __('msg.information') }}</a>
                            </li>
                            <li class="nav-item">
                                <a id="tab-reviews" href="#reviews" class="nav-link" data-bs-toggle="tab"
                                    role="tab">{{ __('msg.reviews') }}</a>
                            </li>
                            <li class="nav-item">
                                <a id="tab-reviews" href="#giftCards" class="nav-link" data-bs-toggle="tab"
                                    role="tab">{{ __('msg.gift_cart') }}</a>
                            </li>
                        </ul>

                        <div class="tab-content" role="tablist">
                            @include('frontend.restaurantpage.restaurant_menu')
                            @include('frontend.restaurantpage.info_restaurant')
                            @include('frontend.restaurantpage.restaurant_reviews')
                            @include('frontend.restaurantpage.gift_cards')
                        </div>
                        <!-- /tab-content -->
                    </div>
                    <!-- /tabs_detail -->
                </div>
                <!-- /col -->
                <div class="col-lg-4" id="sidebar_fixed">
                    @if (count($restaurant->resturantGiftCard) > 0)
                        <div class="purchase-gift-card my-3">
                            <form action="" id="gift-card-form">
                                <div class="d-flex">
                                    <input type="text" placeholder="Type amount here" name="" id="purchase-amount"
                                        class="form-control border-end-0" style="border-radius: 5px 0 0 5px">
                                    <input type="submit" value="Purchase Gift Card" class="btn_1 purchase-gift-btn px-2"
                                        style="border-radius: 0 5px 5px 0">
                                </div>
                                <span id="validation-message-amount" class="text-danger"></span>
                            </form>
                        </div>
                    @endif
                    <div class="box_booking">
                        <div class="head">
                            <h3>{{ __('msg.order_summary') }}</h3>
                            <div class="offer">{{ $restaurant->restaurantname }}</div>
                        </div>
                        <!-- /head -->
                        <div class="main">
                            <div class="main">
                                <div class="body-content">
                                    <div class="container">
                                        <div class="my-wishlist-page">
                                            <div class="row">
                                                <div class="col-md-12 my-mycart">
                                                    <div class="table-responsive">
                                                        <table class="table">
                                                            <thead>
                                                                <tr>
                                                                    <th colspan="4" class="heading-title">
                                                                        {{ __('msg.my_cart') }}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="cartPage">
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div><!-- /.row -->
                                        </div><!-- /.sigin-in-->
                                    </div>
                                </div>
                            </div>
                            <div id="couponCalField">
                                <div class="row opt_order">
                                    <div class="col-6">
                                        <label class="cart-sub-total">{{ __('msg.subtotal') }}</small>
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <label class="inner-left-md cart-sub-total-price"></small>
                                        </label>
                                    </div>
                                </div>
                                <div class="row opt_order">
                                    <div class="col-6">
                                        <label class="cart-sub-total">{{ __('msg.tax') }}</small>
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <label class="inner-left-md cart-total-tax-price"></small>
                                        </label>
                                    </div>
                                </div>
                                <div class="row opt_order">
                                    <div class="col-6">
                                        <label class="cart-grand-total">{{ __('msg.grand_total') }}</small>
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <label class="inner-left-md cart-grand-total-price"></small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="cart-checkout-btn pull-right">
                        @if (Auth::guard('web')->check())
                            <a type="button" href="{{ route('checkout') }}" type="submit"
                                class="btn_1 full-width mb_5">{{ __('msg.procced_checkout') }}</a>
                        @else
                            <button data-bs-toggle="modal" data-bs-target="#userAccountModal" type="button"
                                class="btn_1 full-width mb_5 procced_to_checkout">{{ __('msg.procced_checkout') }}</button>
                        @endif
                    </div>
                </div>

            </div>
            @include('frontend.body.guestUserModal')
    </main>
    @push('scripts')
        <script src="{{ asset('frontend/assets/js/specific_detail.js') }}"></script>
        <script src="{{ asset('frontend/assets/js/datepicker.js') }}"></script>
        <script src="{{ asset('frontend/assets/js/datepicker_func_1.js') }}"></script>

        <script>
            $(document).on('click', '.purchase-gift-btn', function(e) {
                e.preventDefault();
                if (!'{{ Auth::guard('web')->check() }}') {
                    $('#userAccountModal').modal('show');
                } else {
                    const amount = $("#purchase-amount").val();
                    if (!amount) {
                        $("#validation-message-amount").html("Type Gift card amount");
                        return false;
                    }
                    window.location.href = "{{ route('purchase.gift') }}?amount=" + amount + "&is_admin=" + 0;
                }

            })
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let categoryLinks = document.querySelectorAll(".category-link");
                let categoryBar = document.querySelector(".category-sticky");

                function highlightActiveCategory() {
                    let scrollPosition = window.scrollY + 100; // Adjust for sticky bar
                    let activeCategory = null;

                    document.querySelectorAll("[id^='category_']").forEach(function(categorySection) {
                        let categoryId = categorySection.id.replace("category_", "");
                        let categoryLink = document.querySelector(
                            `.category-link[data-category="${categoryId}"]`);

                        if (categorySection.offsetTop <= scrollPosition &&
                            categorySection.offsetTop + categorySection.offsetHeight > scrollPosition) {
                            activeCategory = categoryLink;
                        }
                    });

                    // Remove active class from all links
                    categoryLinks.forEach(link => link.classList.remove("active"));

                    // Add active class to the correct category
                    if (activeCategory) {
                        activeCategory.classList.add("active");

                        // Ensure the active category is visible inside the category bar
                        if (categoryBar) {
                            categoryBar.scrollTo({
                                left: activeCategory.offsetLeft - 50,
                                behavior: "smooth"
                            });
                        }
                    }
                }

                // Scroll event listener
                window.addEventListener("scroll", highlightActiveCategory);

                // Click event to smoothly scroll to the selected category
                categoryLinks.forEach(link => {
                    link.addEventListener("click", function(event) {
                        event.preventDefault();
                        let targetId = this.getAttribute("href").replace("#", "");
                        let targetElement = document.getElementById(targetId);
                        if (targetElement) {
                            window.scrollTo({
                                top: targetElement.offsetTop - 70, // Adjust for sticky bar
                                behavior: "smooth"
                            });
                        }

                        // Auto-scroll the category bar to make sure the selected item is visible
                        categoryBar.scrollTo({
                            left: link.offsetLeft - 50,
                            behavior: "smooth"
                        });
                    });
                });

                // Run on page load to highlight the correct category
                highlightActiveCategory();
            });


            ocument.addEventListener("DOMContentLoaded", function() {
                let leftArrow = document.querySelector(".category-scroll-left");
                let rightArrow = document.querySelector(".category-scroll-right");
                let categoryBar = document.querySelector(".category-sticky");

                // Scroll categories left
                leftArrow.addEventListener("click", function() {
                    categoryBar.scrollBy({
                        left: -150, // Scroll 150px to the left
                        behavior: "smooth" // Smooth scroll
                    });
                });

                // Scroll categories right
                rightArrow.addEventListener("click", function() {
                    categoryBar.scrollBy({
                        left: 150, // Scroll 150px to the right
                        behavior: "smooth" // Smooth scroll
                    });
                });
            });
        </script>
    @endpush
@endsection
