<div class="container">
    @foreach ($restaurants as $restaurant)
        <!-- <h4>{{ $restaurant['restaurantname'] }}</h4> -->
        <div class="list-group">


            <div class="list-group-item">
                <a href="{{ route('restaurant.details', $restaurant['id']) }}">
                    <div class="row">
                        <div class="col-4">
                            <figure>
                                <img src="{{ $restaurant['res_image'] }}" data-src="{{ $restaurant['res_image'] }}"
                                    class="img-fluid lazy" alt="{{ $restaurant['restaurantname'] }}" width="200"
                                    height="100" class="lazy">
                            </figure>
                        </div>


                        <div class="col-8">
                            <h4><span class="icon_house"></span> {{ $restaurant['restaurantname'] }}</h4>
                            <h6> <span class="icon_pin_alt"></span> {{ $restaurant['address'] }},
                                {{ $restaurant['postcode'] }} {{ $restaurant['city'] }}</h6>
                            <span class="icon-clock_2"> </span> {{ __('msg.preparation_time') }} :
                            {{ $restaurant['preparationtime'] }}-<span class="icon-food_icon_delivery">
                                {{ __('msg.delivery_time') }} : {{ $restaurant['deliverytime'] }} </span><br>
                            <span class="icon-clock_2"> <span class="loc_open">{{ $restaurant['delivery_start_time'] }}
                                    - {{ $restaurant['delivery_end_time'] }}</span></span><br>
                            <span class="icon-food_icon_delivery"> {{ __('msg.deliver_distance') }} :
                                {{ $restaurant['delivery_distance'] }} km </span><br>
                            <span class="icon-food_icon_cloche"> {{ __('msg.service') }} : {{ $restaurant['serves'] }}
                            </span>

                            <div class="score"><span>Superb<em>{{ $restaurant->restaurant_ratings['total_reviews'] }}
                                        {{ __('msg.review') }}</em></span><strong>{{ $restaurant->restaurant_ratings['average_rating'] }}</strong>
                            </div>

                            <span class="ribbon off ">{{ $restaurant['discount'] }} % {{ __('msg.discount_coupon') }}
                                : </span>


                        </div>
                    </div>
                </a>

            </div>





        </div>
    @endforeach
</div>
