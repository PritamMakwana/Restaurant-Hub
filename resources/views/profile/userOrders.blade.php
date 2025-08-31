@extends('frontend.main_master')
@push('styles')
    <style>
        .each-item-details {
            margin-bottom: 7px;
        }

        .list-all-orders-header {
            background: #e9820c;
            color: white;
        }

        .list-all-orders-body {
            background: whitesmoke;
        }

        .text-danger {
            color: red;
        }

        .order-type-container {
            margin-bottom: 12px;
        }

        .order-type {
            color: green;
            font-weight: 700;
        }

        .address-details-container {
            margin-bottom: 12px;
        }

        .text-bolder {
            font-weight: 700;
        }

        .ordered-on-container {
            margin-bottom: 12px;
        }
    </style>
@endpush
@section('content')
    <div class="body-content mt-2 mb-2">
        <div class="container">
            <div class="row">
                @include('profile.layouts.sidebar')
                <div class="col-md-10 mt-5">
                    <div class="card">
                        <div class="card-header">{{ auth()->user()->name }}'s Orders</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    @isset($orders)
                                        @foreach ($orders as $order)
                                            @if ($order['customerAddress'] != null)
                                                <div class="card each-item-details">
                                                    <div class="card-header list-all-orders-header">Order:
                                                        #{{ $order['order_number'] }}</div>
                                                    <div class="card-body list-all-orders-body">
                                                        <div class="col-md-12">
                                                            <div class="row">
                                                                <div class="col-md-8">
                                                                    <label class="order-type-container">Order Type: <span
                                                                            class="order-type">{{ displayOrderType($order['order_type']) }}</span></label>
                                                                    <div><label class="order-type-container">Payment Method:
                                                                            <span
                                                                                class="order-type">{{ displayPaymentType($order['payment_type']) }}</span></label>
                                                                    </div>
                                                                    <div class="address-details-container">
                                                                        <label>Delivery Address: </label>
                                                                        <span class="text-bolder">
                                                                            {{ $order['customerAddress']['name'] ?? '' }},
                                                                            {{ $order['customerAddress']['address_register'] }},
                                                                            {{ $order['customerAddress']['city_register'] }},
                                                                            {{ $order['customerAddress']['postcode_register'] }},
                                                                            Ph. {{ $order['customerAddress']['phone_number'] }}
                                                                        </span>
                                                                    </div>
                                                                    <div>
                                                                        <label class="ordered-on-container">Ordered On: <span
                                                                                class="text-bolder">{{ $order['created_at'] }}</span></label>
                                                                    </div>
                                                                    @if ($order['order_type'] == 'is_delivery')
                                                                        <div>
                                                                            <label class="ordered-on-container">Delivery Date:
                                                                                <span
                                                                                    class="text-bolder">{{ $order['delivery_date'] }}
                                                                                    {{ $order['order_time'] . ':00' }}</span></label>
                                                                        </div>
                                                                    @endif
                                                                    @if ($order['order_type'] == 'is_takeaway')
                                                                        <div>
                                                                            <label class="ordered-on-container">Pickup Date:
                                                                                <span
                                                                                    class="text-bolder">{{ $order['pickup_date'] }}
                                                                                    {{ $order['order_time'] . ':00' }}</span></label>
                                                                        </div>
                                                                    @endif
                                                                    <div>
                                                                        <label class="h6">Items Ordered: </label>
                                                                        <table class="table">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Product ID</th>
                                                                                    <th>Product Name</th>
                                                                                    <th>Product Size</th>
                                                                                    <th>Quantity</th>
                                                                                    <th>Price</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                                @foreach ($order['orderItems'] as $orderItem)
                                                                                    <tr>
                                                                                        <td>{{ $orderItem['product_id'] }}</td>
                                                                                        <td>{{ $orderItem['productname'] }}
                                                                                        </td>
                                                                                        <td>{{ $orderItem['productsize'] }}
                                                                                        </td>
                                                                                        <td>{{ $orderItem['qty'] }}</td>
                                                                                        <td>{{ $orderItem['price'] }}</td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            </tbody>
                                                                        </table>
                                                                    </div>

                                                                    <small class="h6">Subtotal: <small
                                                                            class="text-danger">{{ $order['currency'] }}
                                                                            {{ $order['original_amount'] }}</small></small><br>
                                                                    @if ($order['coupon_discount_amount'] != null && $order['coupon_discount_amount'] != 0)
                                                                        <small class="h6">Coupon Discount: <small
                                                                                class="text-danger">{{ $order['currency'] }}
                                                                                {{ $order['coupon_discount_amount'] }}</small></small><br>
                                                                    @endif
                                                                    @if ($order['gift_card_amount'] != null && $order['gift_card_amount'] != 0)
                                                                        <small class="h6">Gift Card Discount Amount: <small
                                                                                class="text-danger">{{ $order['currency'] }}
                                                                                {{ $order['gift_card_amount'] }}</small></small><br>
                                                                    @endif
                                                                    <small
                                                                        class="h6">{{ $order['order_type'] == 'is_delivery' ? 'Delivery Discount' : 'Take Away Discount' }}<small
                                                                            class="text-danger">: {{ $order['currency'] }}
                                                                            {{ $order['order_type_discount_amount'] }}</small></small><br>
                                                                    @if ($order['order_type'] == 'is_delivery')
                                                                        <small class="h6">Delivery
                                                                            Charges: <small
                                                                                class="text-danger">{{ $order['currency'] }}
                                                                                {{ $order['delivery_charge'] }}</small>
                                                                        </small>
                                                                        <br>
                                                                    @endif

                                                                    <small class="h6">Tax: <small
                                                                            class="text-danger">{{ $order['currency'] }}
                                                                            {{ $order['tax'] }}</small>
                                                                    </small>
                                                                    <br>
                                                                    <label class="h4">Total: <span
                                                                            class="text-danger">{{ $order['currency'] }}
                                                                            {{ $order['amount'] }}</span></label>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="order-status-container">
                                                                        <label>Order Status: <span
                                                                                class="text-bolder">{!! getOrderStatusWithHtml($order['order_status']) !!}</span></label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endisset
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
