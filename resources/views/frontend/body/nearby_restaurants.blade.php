@if (count($nearbyRestaurants) > 0)
    <div class="container">
        <div class="main_title">
            <span><em></em></span>
            <h2>{{ __('msg.near_res') }}</h2>
            <a href="{{ route('grid.restaurant.page') }}">{{ __('msg.view_all') }}</a>
        </div>
        <div class="owl-carousel owl-theme carousel_4">
            @foreach ($nearbyRestaurants as $restaurant)
                <div class="item">
                    <div class="strip">
                        <figure>
                            <span class="ribbon off">{{ $restaurant->discount }}% {{ __('msg.discount') }}</span>
                            <img src="{{ asset($restaurant->res_image) }}" data-src="{{ asset($restaurant->res_image) }}"
                                width="460" height="310" class="owl-lazy" alt="">
                            <a href="{{ url('product/restaurantpage/' . $restaurant->id) }}" class="strip_info">
                                <small>{{ $restaurant->category }}</small>
                                <div class="item_title">
                                    <h3>{{ $restaurant->restaurantname }}</h3>
                                    <small>{{ $restaurant->city }}</small>
                                </div>
                            </a>
                        </figure>
                        <ul>
                            <li><span class="loc_open">Now Open</span></li>
                            <li>
                                <div class="score">
                                    <span>Superb<em>{{ $restaurant->restaurant_ratings['total_reviews'] }}
                                            Reviews</em></span><strong>{{ $restaurant->restaurant_ratings['average_rating'] }}</strong>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
@endif
