<div class="row">

    <div class="col-12">
        <div class="main_title version_2">
            <span><em></em></span>
            <h2>{{ __('msg.hot_deal') }}</h2>

            <a href="{{ route('restaurant.page') }}">{{ __('msg.view_all') }}</a>
        </div>
    </div>

    @php
        $products = App\Models\Product::where('hot_deals', '1')->get();

    @endphp
    @foreach ($products as $product)
        <div class="col-md-6">
            <div class="list_home">
                <ul>
                    <li>

                        <a href="{{ url('product/restaurantpage/' . $product->restaurant_id) }}">
                            <figure>
                                <img src="{{ asset($product->product_thambnail) }}"
                                    data-src="{{ asset($product->product_thambnail) }}" alt="" class="lazy">
                            </figure>
                            <div class="score"><strong>9.5</strong></div>
                            <em>
                            </em>
                            <h3>{{ $product->restaurant_name }} </h3>
                            <small>{{ $product->product_name_en }}</small>

                            <ul>
                                @php
                                    $amount = $product->selling_price - $product->discount_price;
                                    $discount = ($amount / $product->selling_price) * 100;
                                @endphp


                                @if ($product->discount_price != null)
                                    <li><span class="ribbon off">{{ round($discount) }}% {{ __('msg.discount') }}</span>
                                    @else
                                        <span class="ribbon off">{{ __('msg.new') }} </span>
                                @endif
                    </li>

                    <li>{{ $product->selling_price }} €
                        <em>
                            {{ date('h:i A') }} Open : 10:00 tot 20:00 uur

                        </em>
                    </li>
                    <li>
                        <div>

                            <button type="button" class="btn_1 small" title="Add to Cart" data-toggle="modal"
                                data-target="#exampleModal "id="{{ $product->id }}" onclick="productView(this.id)"><i
                                    class="icon_cart"></i>{{ __('msg.add_tocart') }}</button>
                        </div>
                    </li>
                </ul>

                </a>

                </li>
                </ul>
            </div>
        </div>
    @endforeach



    <!-- /////////////////////////////////// FOR ORIGINAL PRICE AND DISCOUNT PRICE  //////////////////////////// -->

</div>
<!-- /row -->
<p class="text-center d-block d-md-block d-lg-none"><a href="grid-listing-filterscol.html"
        class="btn_1">{{ __('msg.view_all') }}</a></p>
<!-- /button visibile on tablet/mobile only -->
</div>
