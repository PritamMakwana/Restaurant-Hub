@foreach ($restaurants as $restaurant)
    <div class="col-lg-4" id="sidebar_fixed">
        <div class="box_booking">
            <div class="head">
                <h3>{{ __('msg.order_summary') }}</h3>
                <div class="offer">
                    {{ $restaurant->restaurantname }}
                </div>
            </div>
@endforeach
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
                                        <th colspan="4" class="heading-title">My Cart</th>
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
            <label class="cart-sub-total">Subtotal</small>
            </label>
        </div>
        <div class="col-6">
            <label class="inner-left-md cart-sub-total-price">€{{ App\Facades\Cart::subtotal() }}</small>
            </label>
        </div>
    </div>
    <div class="row opt_order">
        <div class="col-6">
            <label class="cart-sub-total">Tax</small>
            </label>
        </div>
        <div class="col-6">
            <label class="inner-left-md cart-total-tax-price">€{{ App\Facades\Cart::tax() }}</small>
            </label>
        </div>
    </div>
    <div class="row opt_order">
        <div class="col-6">
            <label class="cart-grand-total">Grand Total</small>
            </label>
        </div>
        <div class="col-6">
            <label class="inner-left-md cart-grand-total-price">€{{ App\Facades\Cart::subtotal() }}</small>
            </label>
        </div>
    </div>
</div>
</div><!-- /.cart-shopping-total -->
<div class="cart-checkout-btn pull-right">
    @if (Auth::guard('web')->check())
        <a href="{{ route('checkout') }}" type="submit" class="btn_1 full-width mb_5">PROCCED TO CHEKOUT</a>
    @else
        <button data-toggle="modal" data-target="#userAccountModal" type="button" class="btn_1 full-width mb_5">PROCCED
            TO CHEKOUT</button>
    @endif
</div>
</div>
</div>
</div>
<!-- /box_booking -->
</div>
