@extends('frontend.main_master')

@push('scripts')
    <script src="https://js.stripe.com/v3/"></script>
@endpush
@php
    $stripe_key = env('STRIPE_PUBLISHABLE_API_KEY');
@endphp
@push('styles')
    <link href="{{ asset('frontend/assets/css/booking-sign_up.css') }}" rel="stylesheet">
    <link href="{{ asset('frontend/assets/css/detail-page.css') }}" rel="stylesheet">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" />
    <style>
        /* Basic styling for the modal */
        .modal.show .modal-dialog {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        /* Modal header styling */
        .modal-header {
            background-color: #f8f9fa;
            border-bottom: none;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title {
            font-weight: bold;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
        }

        /* Submit button */
        .submit-btn {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
            border-radius: 8px;
            width: 100%;
            padding: 12px;
            margin-top: 1rem;
            border: none;
        }

        .submit-btn:hover {
            background-color: #0056b3;
        }

        /* Modal content padding */
        .modal-body {
            padding: 2rem;
        }


        /* Card Input Field */
        #card-element {
            background-color: white;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-shadow: inset 0px 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        /* Pay Button */
        .pay-btn {
            width: 100%;
            padding: 14px;
            background-color: #007bff;
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        /* Close Button */
        .close-button {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 20px;
            cursor: pointer;
            color: #555;
        }

        /* Add subtle box-shadow */
        #payment-form {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Card Number Icon */
        .card-number-icon {
            position: absolute;
            left: 10px;
            top: 12px;
            font-size: 18px;
            color: #6b6bff;
        }
    </style>
@endpush
@section('content')
    <form novalidate class="register-form checkout-page-form needs-validation"
        action="{{ $molliePaymentVialbale ? route('mollie.payment') : route('cod.payment.process') }}" method="POST">
        @csrf
        <div class="container margin_60_40">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <input type="hidden" name="gift_card_number" class="gift-card-number-value" />
                    <ul class="nav nav-tabs flex-nowrap overflow-x-auto" id="stepTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="order-type-tab" data-toggle="tab" href="#order-type"
                                role="tab" onclick="orderTyeToggle()">Order Type</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="payment-tab" data-toggle="tab" href="#payment" role="tab"
                                onclick="paymentTabValidatMinumuneOrderAmount()">{{ __('msg.payment') }}</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="tab-content my-5 col-md-10 offset-md-1" id="stepTabContent">
                <div class="tab-pane fade show active" id="order-type" role="tabpanel">
                    <!-- Order Type content -->
                    <div class="box_booking_2 style_2">
                        <div class="head">
                            <div class="title">
                                <h3>{{ __('msg.order_type_address') }}</h3>
                            </div>
                        </div>
                        <!-- /head -->
                        <div class="main">
                            <div class="row my-3 opt_order">
                                <div class="col-6">
                                    <label class="container_radio">{{ __('msg.delivery') }}</small>
                                        <input onchange="optOrderType();  " type="radio" value="is_delivery"
                                            name="opt_order">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="col-6">
                                    <label class="container_radio">{{ __('msg.takeaway') }}</small>
                                        <input onchange="optOrderType(); " type="radio" value="is_takeaway"
                                            name="opt_order" checked>
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                            </div>
                            <div class="row my-3">
                                <div class="col-6">
                                    <label>{{ __('msg.req_orderdate') }}</label>
                                    <div class="input-group date" id="datepicker">
                                        <input name="order_date" class="form-control"
                                            value="{{ Carbon\Carbon::now()->format('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <label>{{ __('msg.req_ordertime') }}</label>
                                        @if ($deliveryTimings)
                                            <select required class="form-control" name="delivery_time" id="delivery-time">
                                                <option value="" disabled selected>{{ __('msg.select_ordertime') }}
                                                </option>
                                                @foreach ($deliveryTimings as $deliveryTiming)
                                                    <option value="{{ $deliveryTiming }}">{{ $deliveryTiming }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <span class="text-danger res-close-text">{{ __('msg.close_message') }}</span>
                                        @endif
                                        <span id="delivery-time-error"
                                            style="color: red; display: none;">{{ __('msg.ordertime_message') }}</span>
                                    </div>
                                    @error('delivery_time')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label>{{ __('msg.order_notes') }}</label>
                                <textarea class="form-control" cols="30" rows="8" name="notes" placeholder="{{ __('msg.order_notes') }}"></textarea>
                            </div>

                            <div class="my-2 minimum-order-value-show text-center">
                                @if ($minimumOrderDetails['min_order_value'] != null)
                                    {{ __('msg.minimum_order') }} <span class="text-danger">€
                                        <span
                                            class="min-order-value">{{ $minimumOrderDetails['min_order_value'] }}</span></span>
                                @endif
                            </div>
                        </div>

                        {{-- address sections --}}
                        <div>
                            <div class="main" style="margin-top: -3%;">
                                <div class="my-3 mb-4">
                                    <div class="head">
                                        <div class="title">
                                            <h3>{{ __('msg.select_aadress') }}
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <select name="customer_address" class="change-delivery-address form-control">
                                        @foreach ($customerAddresses as $items)
                                            <option value="{{ $items['id'] }}">
                                                {{ $items['name'] }},
                                                {{ $items['address_register'] }},
                                                {{ $items['city_register'] }},
                                                {{ $items['postcode_register'] }},
                                                Phone: {{ $items['phone_number'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @if (auth()->guard('web')->check())
                                <div class="main col-sm-4">
                                    <button type="button"
                                        class="btn_1 full-width mb_5 addAddress">{{ __('msg.add_address') }}</button>
                                </div>
                            @endif
                            <div id="addAddress" class="main" style="display:none;">
                                <div class="head rounded">
                                    <div class="title">
                                        <h3>{{ __('msg.add_address') }}</h3>
                                    </div>
                                </div>
                                <div class="main">
                                    <div class="form-group">
                                        <label for="username">{{ __('msg.full_name') }}</label>
                                        <input required type="text" name="newName" id="newName"
                                            class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="phone">{{ __('msg.phone_number') }}</label>
                                        <input required class="form-control" type="text" name="newPhone"
                                            id="newPhone">
                                    </div>
                                    <div class="form-group">
                                        <label for="address">{{ __('msg.street') }}</label>
                                        <input required class="form-control" type="text" name="newAddress"
                                            id="newAddress">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="city">{{ __('msg.city') }}</label>
                                                <input required class="form-control" type="text" name="newCity"
                                                    id="newCity">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="postcode">{{ __('msg.postcode') }}</label>
                                                <input class="form-control" type="text" name="newPostcode"
                                                    id="newPostcode">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">
                                            <button type="button"
                                                class="btn_1 full-width mb_5 submitNewAddress">{{ __('msg.add') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end">
                        <button class="btn_1 next-step btn-sm" data-next="#payment-tab" id="address_tab"
                            onclick="paymentSummaryValidatMinumuneOrderAmount()"> {{ __('msg.next_payment') }}
                            <i class="fa fa-arrow-right"></i>
                        </button>
                    </div>

                </div>

                {{-- pyment and summary sections --}}
                <div class="tab-pane fade" id="payment" role="tabpanel">
                    <div class="box_booking_2 style_2 select-payment-method">
                        <input type="radio" hidden value="cp" name="payment_method">
                        <div class="head">
                            <div class="title">
                                <h3>{{ __('msg.next_payment') }}</h3>
                            </div>
                        </div>
                        <!-- /head -->
                        <div class="main">
                            @if ($molliePaymentVialbale)
                                <div class="payment_select">
                                    <label class="container_radio">{{ __('msg.mp') }}
                                        <input type="radio" value="mp" checked name="payment_method"
                                            onclick="paymentMethodSelection('mp')">
                                        <span class="checkmark"></span>
                                    </label>
                                    <i class="icon_creditcard"></i>
                                </div>
                            @endif

                            {{-- change when pushed the code --}}
                            @if ($stripePaymentActive)
                                <div class="payment_select">
                                    <label class="container_radio">{{ __('msg.mp_stripe') }}
                                        <input type="radio" value="sp" name="payment_method" id="viewCardDetails"
                                            onclick="paymentMethodSelection('sp')">
                                        <span class="checkmark"></span>
                                    </label>
                                    <i class="icon_creditcard"></i>
                                </div>
                            @endif

                            @if ($codApplicable)
                                <div class="payment_select">
                                    <label class="container_radio">{{ __('msg.cod') }}
                                        <input type="radio" value="cod" @if (!$molliePaymentVialbale)  @endif
                                            name="payment_method">
                                        <span class="checkmark"></span>
                                    </label>
                                    <i class="icon_wallet"></i>
                                </div>
                            @endif
                        </div>
                        {{-- summary section --}}
                        <div>
                            <div class="main">
                                <div>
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
                                <div class="my-2 mb-3">
                                    <select id="code-type-selector" class="form-control">
                                        <option value="" selected disabled>{{ __('msg.code_type') }}</option>

                                        @if ($isCoupon)
                                            <option value="discount">{{ __('msg.discount_coupon') }} </option>
                                        @endif

                                        <option value="gift-card">{{ __('msg.gift_code') }} </option>
                                    </select>

                                    <table class="table mt-1" id="discount-table" style="display: none;">
                                        <thead>
                                            <th>
                                                <span class="estimate-title">{{ __('msg.d_code') }}</span>
                                            </th>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="form-group">
                                                        <input value="{{ session()->get('appliedCouponCode') }}"
                                                            type="text"
                                                            class="form-control unicase-form-control text-input"
                                                            placeholder="{{ __('msg.y_coupone') }}" id="coupon_name">
                                                    </div>
                                                    <div class="clearfix pull-right">
                                                        <button type="button"
                                                            class="btn_1 small apply-cart-coupon">{{ __('msg.apply_coupon') }}</button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table mt-1" id="gift-card-table" style="display: none;">
                                        <thead>
                                            <th>
                                                <span class="estimate-title">{{ __('msg.g_code') }}</span>
                                            </th>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="form-group">

                                                        <input value="{{ session()->get('appliedCouponCode') }}"
                                                            type="text"
                                                            class="form-control unicase-form-control text-input"
                                                            placeholder="{{ __('msg.g_code') }}" id="gift-card-number">
                                                    </div>
                                                    <div class="clearfix pull-right">
                                                        <button type="button"
                                                            class="btn_1 small apply-gift-card">{{ __('msg.apply_gcode') }}</button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td>{{ __('msg.subtotal') }}:</td>
                                            <td>€ <span class="cart-subtotal-amount">{{ $cartTotal }}</span>
                                            </td>
                                        </tr>

                                        <tr class="cart-discount-row" id="cart-discount-row">
                                        </tr>

                                        <tr class="cart-gift-discount-row" id="cart-gift-discount-row">
                                        </tr>

                                        <tr class="discount-row" id="discount-row">

                                        </tr>
                                        <tr id="delivery-charge-table-row">
                                        </tr>

                                        <tr>
                                            <td>{{ __('msg.tax') }}: </td>
                                            <td><span class="checkout-tax">€ {{ App\Facades\Cart::tax() }}</span></td>
                                        </tr>
                                        <tr>
                                            <td>Total: </td>
                                            <td id="totalValue">
                                                <span class="checkout-total cart-total">€
                                                    {{-- {{ session('couponDiscountPercent')
                                                        ? round(Cart::subtotal() * ((100 - session('couponDiscountPercent')) / 100), 2)
                                                        : Cart::subtotal() }} --}}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div class="mb-2 minimum-order-value-show">
                                    @if ($minimumOrderDetails['min_order_value'] != null)
                                        {{ __('msg.minimum_order') }}: <span class="text-danger">€
                                            <span
                                                class="minimum-order-amount">{{ $minimumOrderDetails['min_order_value'] }}</span></span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button class="btn btn-secondary prev-step btn-sm" data-prev="#order-type-tab"
                            onclick="goBack()"><i class="fa fa-arrow-left"></i>
                            {{ __('msg.order_t') }}</button>
                        <div id="orderNow" {!! $showOrderButton['success'] != true ? 'style="display:none"' : '' !!}>
                            <button type="button" onclick="submitOrder()"
                                class="btn_1 mb_5 btn-sm">{{ __('msg.order_now') }}</button>
                        </div>
                    </div>
                    <div class="text-center mt-2"><small>{{ __('msg.call') }}<strong>0487 82 14
                                55</strong></small></div>
                </div>

            </div>
        </div>
        </div>
    </form>

    @if ($stripePaymentActive)
        <!-- Stripe Payment Modal -->
        <div class="modal fade" id="stripePaymentModal" tabindex="-1" aria-labelledby="stripePaymentModalLabel"
            aria-hidden="true">
            <form id="payment-form" method="post" action="{{ route('stripe.checkout.credit-card') }}">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="stripePaymentModalLabel">Card Information</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input name="opt_order" type="hidden" class="stripe_opt_order" />
                            <input name="order_date" type="hidden" class="stripe_order_date" />
                            <input name="delivery_time_stripe" type="hidden" class="stripe_delivery_time" />
                            <input name="customer_address" type="hidden" class="stripe_customer_address" />
                            <input name="payment_method" type="hidden" class="stripe_payment_method" value="sp" />
                            <div id="card-element"></div>
                            <div id="card-errors" role="alert"></div>
                            <div class="class stripe-submit-button"></div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @endif
@endsection

@push('scripts')
    <script src="//cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script>
        function goBack() {
            location.reload();
            document.getElementById('is_takeaway').checked = true;
            optOrderType();
        }

        function orderTyeToggle() {
            if ($('.order-type-toggle').html() == 'Order Type') {
                location.reload();
                document.getElementById('is_takeaway').checked = true;
                optOrderType();
            }
        }

        var isNotProceed = false;
        var isDeliverable = @json($isDeliverable);
        var changedOptOrder = $("input[type='radio'][name='opt_order']:checked").val();
        $(document).ready(function() {
            $('.next-step').click(function() {
                if (isNotProceed) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Wait for next step',
                        text: 'Changes are prceessing...',
                    });
                    return false;
                }
                var nextTab = $(this).data('next');
                if (nextTab == '#payment-tab') {
                    if ($('input[name="delivery_time"]').val() == "") {
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __('msg.order_msg_timerr') }}'
                        });
                        return false;
                    }
                    if (isDeliverable == false && changedOptOrder == 'is_delivery') {
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __('msg.del_msg_err_t') }}',
                            text: '{{ __('msg.del_msg_err_text') }}',
                        });
                        return false;
                    }

                }

                $(nextTab).tab('show');
            });

            $('.prev-step').click(function() {
                var prevTab = $(this).data('prev');
                $(prevTab).tab('show');
            });
        });
    </script>
    <script>
        var restaurantId = "{{ $restaurantDetails['restaurant_id'] }}";
        var closedDays = `[{{ $closedDays }}]`;
        var getOrderTimingsEndpoint = "{{ route('cart.get.timings') }}";
        $('input[name="order_date"]').datepicker({
            startDate: new Date(),
            daysOfWeekDisabled: closedDays,
            autoclose: true,
        }).on('changeDate', function(e) {
            $('#address_tab').prop('disabled', false);
            $('input[name="delivery_time"]').prop('disabled', false);
            $('.res-close-text').text('');
            $('input[name="delivery_time"]').val('');
            var date = new Date(e.date);
            $.ajax({
                type: 'POST',
                url: getOrderTimingsEndpoint,
                data: {
                    restaurant_id: restaurantId,
                    date: date.toLocaleDateString(),
                },
                success: function(data) {
                    var timingHtml = '';
                    data.delivery_timings.forEach(element => {
                        timingHtml += '<option value="' + element + '"></option>';
                    });
                    $('#openingHours').html(timingHtml);
                },
                error: function(error) {
                    $('#address_tab').prop('disabled', true);
                    console.log(error);
                    Swal.fire({
                        icon: 'error',
                        title: error.responseJSON.message
                    });
                }
            });
        });
    </script>
    <script>
        var applyCouponUrl = "{{ route('cart.coupon.apply') }}";
        var restaurantID = "{{ $restaurantDetails['restaurant_id'] }}";
        var applyGiftCardUrl = "{{ route('gift.card.apply') }}";
        var applyReferralCodeUrl = "{{ route('gift.card.apply') }}";
    </script>
    <script>
        var cartTotal = "{{ round($cartTotal) }}";
        var minimumOrder = localStorage.getItem('check-min-order-amount');

        function submitOrder() {
            if (parseInt(cartTotal) < parseInt(minimumOrder)) {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('msg.min_order_msg1') }}' + minimumOrder
                });
            } else if ($('input[name="delivery_time"]').val() == "") {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('msg.order_msg_timerr') }}'
                });
            } else {
                $('.checkout-page-form').submit();
            }
        }

        setTimeout(function() {
            customerAddress();
        }, 3000);

        function customerAddress() {
            var id = $('.change-delivery-address').val();
            var url = "{{ route('cart.change.customer.address') }}";

            $.ajax({
                method: 'post',
                url: url,
                data: {
                    "csrf": "{{ csrf_token() }}",
                    "address_id": id,
                    "resturant_id": "{{ $restaurantDetails['restaurant_id'] }}",
                },
                success: function(data) {

                    const amount = parseFloat(data.amount);
                    const distance = parseFloat(data.distance);
                    const title = data.title;
                    const discount = parseFloat(data.discount);
                    if ($("input[type='radio'][name='opt_order']:checked").val() == 'is_delivery') {
                        $('#discount-row').html(
                            `<td class="">${title} :</td><td>€ <span class="">${discount}</span></td>`
                        );

                        $('#delivery-charge-table-row').html(
                            `<td class="">Delivery Charsssges :</td><td>€ <span class="">${distance}</span></td>`
                        );
                        $('#totalValue').html(``);
                        $('#totalValue').html(
                            `€ <span class="checkout-total cart-total">${amount.toFixed(2)}</span>`);
                    } else {
                        $('#discount-row').html(
                            `<td class="">${title} :</td><td>€ <span class="">${discount}</span></td>`
                        );
                        $('#totalValue').html(``);
                        $('#delivery-charge-table-row').html('');
                        $('#totalValue').html(
                            `€ <span class="checkout-total cart-total">${amount.toFixed(2)}</span>`
                        );
                    }
                    deliveryOnMinValue(data.isDeliveryAvailable);

                    let totalValue = $('.cart-total').text().replace('€', '').trim();
                    $('.miniCartTotal').text(`€ ${totalValue}`);

                },
                error: function(error) {
                    $('#orderNow').css('display', 'none');
                    isDeliverable = false;
                    if (error.responseJSON.minOrder) {
                        $('.minimum-order-value-show').html(
                            '<span>{{ __('msg.minimum_order') }}: </span><span class="text-danger">€' +
                            error.responseJSON.minOrder + '</span>');
                    }
                    Swal.fire({
                        icon: 'error',
                        title: error.responseJSON.message,
                    })
                }
            });
        }

        optOrderType();

        function optOrderType() {

            isNotProceed = true;
            var opt_order = $("input[type='radio'][name='opt_order']:checked").val();
            changedOptOrder = opt_order;
            togglePaymentMethodSelection(opt_order);
            var url = "{{ route('cart.min.val.req') }}";
            axios.post(url, {
                    type: opt_order,
                    address_id: $('.change-delivery-address').val(),
                    _token: $('meta[name="csrf-token"]').attr('content'),
                }).then(function(response) {
                    if (response.data.min_order_value != null) {
                        $('.minimum-order-value-show').html(
                            '<span>Minimum Order Value Is: </span><span class="text-danger">€' + response.data
                            .min_order_value + '</span>');
                    } else {
                        $('.minimum-order-value-show').html('');
                    }
                    localStorage.setItem('check-min-order-amount', String(response.data.min_order_value));
                    if (response.data.success == true) {
                        miniCart();
                        cart();
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __('msg.o_msg_title') }}'
                        });
                        isNotProceed = false;

                        $('#orderNow').css('display', 'block');
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __('msg.o_msg_title') }}'
                        });
                        isNotProceed = false;


                        $('#orderNow').css('display', 'none');

                    }
                })
                .catch(function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: error.data.responseJSON.message
                    });
                    $('#orderNow').css('display', 'none');
                })
            setTimeout(function() {
                customerAddress();
            }, 3000);
        }

        function togglePaymentMethodSelection(opt_order) {
            $('#del_type').html(opt_order == 'is_takeaway' ? 'Takeaway' : 'Delivery');

            $.ajax({
                url: "{{ route('order.type.delivery.select') }}",
                type: 'POST',
                data: {
                    action: opt_order == 'is_takeaway' ? 'clear' : 'set',
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    // if (response.success) {
                    //     console.log(opt_order === 'is_takeaway' ? 'DeliverySelect cleared' :
                    //         'DeliverySelect set');
                    // }
                }
            });
        }
    </script>
    @if ($storeOpen == false)
        <script>
            Swal.fire({
                icon: 'error',
                title: '{{ __('msg.store_close_msg') }}',
                text: '{{ __('msg.store_c_txt ') }}',
            });
        </script>
    @endif

    @if ($minimumOrderDetails['success'] == false && $minimumOrderDetails['min_order_value'] != null)
        <script>
            Swal.fire({
                icon: 'error',
                title: '{{ __('msg.add_cartmsg') }}',
                text: "€ {{ $minimumOrderDetails['min_order_value'] }}",
            }).then(function() {
                window.location.replace(document.referrer);
            });
        </script>
    @endif
    <script>
        $('.addAddress').click(function() {
            $('#addAddress').toggle();
            if ($(this).text() === 'Add Address') {
                $(this).text('Cancel').removeClass('btn_1').addClass('btn btn-danger');
            } else {
                $(this).text('Add Address').removeClass('btn btn-danger').addClass('btn_1');
            }
        });
        $('.submitNewAddress').click(function() {
            var name = $('#newName').val();
            var phone = $('#newPhone').val();
            var address = $('#newAddress').val();
            var city = $('#newCity').val();
            var post = $('#newPostcode').val();

            if (name === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Full Name is required'
                });
                return;
            }
            if (phone === "" || !/^\d+$/.test(phone)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Valid Phone Number is required'
                });
                return;
            }
            if (address === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Address is required'
                });
                return;
            }
            if (city === "") {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'City is required'
                });
                return;
            }
            if (post === "" || !/^\d+$/.test(post)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'Valid Postcode is required'
                });
                return;
            }


            $.ajax({
                method: 'POST',
                url: "{{ route('customer.address.add') }}",
                data: {
                    "csrf": "{{ csrf_token() }}",
                    "name": name,
                    "phone": phone,
                    "address": address,
                    "city": city,
                    "post": post
                },
                success: function(data) {
                    Swal.fire({
                        icon: 'success',
                        title: '{{ __('msg.add_adres') }}',
                        text: data.message,
                    }).then(() => {
                        location.reload();
                    })
                },
                error: function(error) {
                    Swal.fire({
                        icon: 'error',
                        title: '{{ __('msg.err_add_adres') }}',
                        text: error.responseJSON.error,
                    })
                }
            })
        });
    </script>
    <script>
        $('.change-delivery-address').change(function() {
            isNotProceed = true;
            id = $('.change-delivery-address').val();
            var url = "{{ route('customer.delivery.address.change') }}"
            var opt_order = $("input[type='radio'][name='opt_order']:checked").val();
            $.ajax({
                method: 'post',
                url: url,
                data: {
                    "csrf": "{{ csrf_token() }}",
                    "address_id": id,
                    "order_type": opt_order,
                    "resturant_id": "{{ $restaurantDetails['restaurant_id'] }}",
                },
                success: function(data) {
                    $('#username').val(data.name);
                    $('#phone').val(data.phone_number);
                    $('#address').val(data.address_register);
                    $('#city').val(data.city_register);
                    $('#postcode').val(data.postcode_register);
                    $('#orderNow').css('display', 'block');
                    isDeliverable = true;
                    Swal.fire({
                        icon: 'success',
                        title: '{{ __('msg.del_adrs_change') }}',
                        text: data.message,
                    });
                    $('.minimum-order-value-show').html(
                        '<span>{{ __('msg.minimum_order') }}: </span><span class="text-danger">€' +
                        data
                        .minOrder + '</span>');
                    isNotProceed = false;
                },
                error: function(error) {
                    $('#orderNow').css('display', 'none');
                    isDeliverable = false;
                    if (error.responseJSON.minOrder) {
                        $('.minimum-order-value-show').html(
                            '<span>{{ __('msg.minimum_order') }}: </span><span class="text-danger">€' +
                            error.responseJSON.minOrder + '</span>');
                    }
                    Swal.fire({
                        icon: 'error',
                        title: error.responseJSON.message,
                    })
                    isNotProceed = false;
                }
            });
        })
    </script>
    <script>
        $(document).on('change', 'input[name="payment_method"]', function() {
            switch ($(this).val()) {
                case "mp":
                    $('.checkout-page-form').attr('action', "{{ route('mollie.payment') }}");
                    break;
                case "sp":
                    $('.checkout-page-form').attr('action', "{{ route('stripe.payment') }}");
                    break;
                case "cod":
                    $('.checkout-page-form').attr('action', "{{ route('cod.payment.process') }}");
                    break;
                case "cp":
                    $('.checkout-page-form').attr('action', "{{ route('takeaway.order.process') }}");
                    break;
            }
        })
    </script>

    <script>
        $(document).ready(function() {
            $('#code-type-selector').change(function() {
                var selectedOption = $(this).val();

                $('#discount-table, #gift-card-table').hide();

                if (selectedOption === 'discount') {
                    $('#discount-table').show();
                } else if (selectedOption === 'gift-card') {
                    $('#gift-card-table').show();
                }
            });
        });
    </script>
    {{-- sweetalert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        //end change on customer address this find order price
        function paymentMethodSelection(paymentType) {
            if (paymentType === 'sp') {
                let amount = $('.cart-total').text().replace('€', '').trim();
                $.ajax({
                    url: '{{ route('stripe.payment.intent') }}',
                    type: 'POST',
                    data: {
                        'csrf': '{{ csrf_token() }}',
                        'amount': amount,
                    },
                    success: function(response) {
                        if (response.intent) {
                            $('.stripe-submit-button').html('');
                            $('.stripe-submit-button').append(
                                `<button type="submit" name="submit_button" id="submit-button" class="btn btn-primary pay-btn" data-secret="${response.intent}">Stripe Pay</button>`
                            );
                            callStripe(response.intent);
                        } else {
                            console.error('Client secret not returned');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error in checkout:', error);
                    }
                });
            } else {
                $('.pay-btn').remove();
            }
        }

        function callStripe(clientSecret) {
            var publishablekey = '{{ env('STRIPE_PUBLISHABLE_API_KEY') }}';
            var stripe = Stripe(publishablekey);
            var elements = stripe.elements();
            var cardElement = elements.create('card');
            cardElement.mount('#card-element');
            // const clientSecret = $('#card-button').data('secret');
            cardElement.addEventListener('change', function(event) {
                var displayError = document.getElementById('card-errors');
                if (event.error) {
                    displayError.textContent = event.error.message;
                } else {
                    displayError.textContent = '';
                }
            });
            var form = document.getElementById('payment-form');
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                stripe.handleCardPayment(clientSecret, cardElement, {
                        payment_method_data: {
                            billing_details: {
                                name: '{{ auth()->user()->name }}',
                                email: '{{ auth()->user()->email }}',
                                address: {
                                    line1: '{{ auth()->user()->customerAddresses->first()->address_register }}',
                                    city: '{{ auth()->user()->customerAddresses->first()->city_register }}',
                                    postal_code: '{{ auth()->user()->customerAddresses->first()->postcode_register }}',
                                    country: 'BE'
                                }
                            }
                        }
                    })
                    .then(function(result) {
                        if (result.error) {
                            var errorElement = document.getElementById('card-errors');
                            errorElement.textContent = result.error.message;
                        } else {
                            $('.pay-btn').prop('disabled', true).text('Processing the payment...');
                            $('.stripe_opt_order').val($("input[type='radio'][name='opt_order']:checked")
                                .val());
                            $('.stripe_order_date').val($('input[name="order_date"]').val());
                            $('.stripe_delivery_time').val($('#delivery-time').val());
                            $('.stripe_customer_address').val($('.change-delivery-address').val());
                            HTMLFormElement.prototype.submit.call(form);
                        }
                    });
            });
        }



        $('.change-delivery-address').change(function() {
            isNotProceed = true;
            customerAddress();
        })
        //end change on customer address this find order price


        //Type select wise delivery price find
        var minOrderValue = 0;

        function deliveryOnMinValue(minOrderValueDelivery = null) {

            const isDeliveryChecked = document.querySelector('input[name="opt_order"][value="is_delivery"]').checked;
            const isTakeawayChecked = document.querySelector('input[name="opt_order"][value="is_takeaway"]').checked;

            if (isDeliveryChecked) {
                minOrderValue = minOrderValueDelivery;
                if (minOrderValue != null && minOrderValue != "") {

                    $('.minimum-order-value-show').html(
                        '<span>{{ __('msg.minimum_order') }}: </span><span class="text-danger">€' +
                        minOrderValue + '</span>');

                    document.getElementById('address_tab').setAttribute('data-next', '#payment-tab');
                    window.location.href = document.getElementById('address_tab').dataset.next;

                } else {

                    $('.minimum-order-value-show').html(`
                        <div class="alert alert-danger d-inline-block" role="alert">
                            <strong>Note:</strong> {{ __('msg.del_msg_err_text') }}.
                        </div>
                    `);

                    // Swal.fire({
                    //     title: "{{ __('msg.del_msg_err_t') }}",
                    //     text: "{{ __('msg.del_msg_err_text') }}",
                    //     icon: "warning",
                    //     showCancelButton: false,
                    //     confirmButtonText: "OK",
                    // });
                    document.getElementById('address_tab').removeAttribute('data-next');
                }
            }

            if (isTakeawayChecked) {
                minOrderValue = parseFloat('{{ $MinimumOrderPrice }}');
            }

        }
        //End Type select wise delivery price find


        //Payment Summary button in order price minumun validation 
        function paymentSummaryValidatMinumuneOrderAmount() {

            var currentOrderValue = parseFloat($('.checkout-total').text());
            if (currentOrderValue < minOrderValue) {

                var redirectToMenuUrl =
                    "{{ route('restaurant.details', ['restaurant_id' => $restaurantDetails['restaurant_id']]) }}";

                Swal.fire({
                    title: "{{ __('msg.min_order_msg') }}",
                    text: "{{ __('msg.min_order_msg1') }}" + minOrderValue + ". {{ __('msg.min_order_msg2') }}",
                    icon: "warning",
                    showCancelButton: false,
                    confirmButtonText: "{{ __('msg.add_more') }}",
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = redirectToMenuUrl;
                    }
                });

                document.getElementById('address_tab').removeAttribute('data-next');
            } else {
                document.getElementById('address_tab').setAttribute('data-next', '#payment-tab');
                window.location.href = document.getElementById('address_tab').dataset.next;
                validateDeliveryTime();
            }
        }
        //end Payment Summary button in order price minumun validation 

        //payment tab in order price minumun validation 
        function paymentTabValidatMinumuneOrderAmount() {

            var currentOrderValue = parseFloat($('.checkout-total').text());
            if (currentOrderValue < minOrderValue) {
                var redirectToMenuUrl =
                    "{{ route('restaurant.details', ['restaurant_id' => $restaurantDetails['restaurant_id']]) }}";

                Swal.fire({
                    title: "{{ __('msg.min_order_msg') }}",
                    text: "{{ __('msg.min_order_msg1') }}" + minOrderValue + ". {{ __('msg.min_order_msg2') }}",
                    icon: "warning",
                    showCancelButton: false,
                    confirmButtonText: "{{ __('msg.add_more') }}",
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = redirectToMenuUrl;
                    }
                });

                document.getElementById('payment-tab').removeAttribute('href');
                document.getElementById('payment-tab').setAttribute('href', '#order-type');
            } else {
                document.getElementById('payment-tab').setAttribute('href', '#payment');
                validateDeliveryTime();
            }
        }
        //end payment tab in order price minumun validation 

        //select order time is required
        function validateDeliveryTime() {
            const deliveryTimeSelect = document.getElementById('delivery-time');
            const errorMessage = document.getElementById('delivery-time-error');

            if (deliveryTimeSelect.value === "") {
                document.getElementById('address_tab').removeAttribute('data-next');
                document.getElementById('payment-tab').removeAttribute('href');
                errorMessage.style.display = "inline";

            } else {
                errorMessage.style.display = "none";
                document.getElementById('address_tab').setAttribute('data-next', '#payment-tab');
                window.location.href = document.getElementById('address_tab').dataset.next;
                document.getElementById('payment-tab').setAttribute('href', '#payment');
            }
        }
        //end select order time is required
        // Show the modal when the radio button is clicked
        document.getElementById('viewCardDetails').addEventListener('click', function() {
            $('#stripePaymentModal').modal('show');
        });
    </script>
@endpush
