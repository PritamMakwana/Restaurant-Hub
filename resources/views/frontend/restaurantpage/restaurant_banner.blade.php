<div class="hero_in detail_page background-image" style="background-image: url({{ asset($restaurant->res_bannerimage) }})"
    width="780" height="180" alt="" class="lazy">)">
    <div class="wrapper opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.5)">
        <div class="container">
            <div class="main_info">
                <div class="row">
                    <div class="col-xl-4 col-lg-5 col-md-6">
                        <div class="head">
                            <div class="score"><span>Superb<em>350 Reviews</em></span><strong>8.9</strong></div>
                        </div>
                        <h1>{{ $restaurant->restaurantname }}</h1>
                        {{ $restaurant->address }}, {{ $restaurant->postcode }} {{ $restaurant->city }}
                    </div>
                    <div class="col-xl-8 col-lg-7 col-md-6 position-relative">
                        <div class="buttons clearfix">
                            <span class="magnific-gallery">
                                <a href="{{ asset($restaurant->res_image) }}" class="btn_hero" title="Photo title"
                                    data-effect="mfp-zoom-in"><i class="icon_image"></i>View photos</a>
                                <a href="{{ asset($restaurant->res_bannerimage) }}" title="Photo title"
                                    data-effect="mfp-zoom-in"></a>
                            </span>
                            <a href="" class="btn_hero wishlist"><i class="icon_heart"></i>Wishlist</a>
                            <a href="{{ route('mycart') }}" class="btn_hero wishlist"><i class="icon_cart"></i>My
                                Cart</a>
                        </div>
                    </div>
                </div>
                <!-- /row -->
            </div>
            <!-- /main_info -->
        </div>
    </div>
</div>
