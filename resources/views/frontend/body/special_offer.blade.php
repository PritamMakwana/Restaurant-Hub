@php
    $footerdetail = App\Models\FooterDetails::get();
@endphp
<div class="col-12">
    <div class="main_title version_2">
        <span><em></em></span>
        @foreach ($footerdetail as $item)
            <h2>{{ $item->popular_restaurantText1 }}</h2>
            <p>{{ $item->popular_restaurantText2 }}</p>
            <a href="{{ route('restaurant.page') }}">View All</a>
        @endforeach

    </div>
</div>

@php
    $products = App\Models\Product::where('special_offer', '1')->get();

@endphp
<div class="row">
    @foreach ($products as $product)
        <div class="col-md-4">
            <div class="list_home">
                <ul>
                    @if ($product->special_offer == 1)
                        <li>
                            <a href="{{ url('product/restaurantpage/' . $product->restaurant_id) }}">
                                <figure>
                                    <img src="{{ asset($product->product_thambnail) }}"
                                        data-src="{{ asset($product->product_thambnail) }}" alt="" class="lazy"
                                        width="320" height="280">
                                </figure>
                                <div class="score"><strong>9.5</strong></div>
                                <em>
                                </em>
                                <h3>{{ $product->product_name_en }} </h3>
                                <small>{{ $product->long_descp_en }}</small>

                                <ul>
                                    @php
                                        $amount = $product->selling_price - $product->discount_price;
                                        $discount = ($amount / $product->selling_price) * 100;
                                    @endphp


                                    @if ($product->discount_price != null)
                                        <li><span class="ribbon off">{{ round($discount) }}% Discount</span>
                                        @else
                                            <span class="ribbon off">New </span>
                                    @endif
                        </li>

                        <li><em> € {{ $product->selling_price }} </em>
                            <br>
                        </li>
                    @else
                        <ul>
                            <li>
                                <div>
                                    <h6>This moment we have no special offer</h6>
                                </div>
                            </li>
                        </ul>
                    @endif





                    <li>
                        <div>

                            <button type="button" class="btn_1 small" title="Add to Cart" data-toggle="modal"
                                data-target="#exampleModal "id="{{ $product->id }}" onclick="productView(this.id)"><i
                                    class="icon_cart"></i>Add to Cart</button>
                        </div>
                    </li>
                </ul>

                </a>

                </li>
                </ul>
            </div>
        </div>
    @endforeach
</div>
