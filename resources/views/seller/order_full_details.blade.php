@extends('seller.seller_master')
@section('seller')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-3">
            @if (Session::has('error'))
                <div class="alert alert-success" role="alert">
                    {{ session::get('error') }}
                </div>
            @endif
            <!-- Breadcrumbs-->
            <ol class="breadcrumb mt-5">
                <li class="breadcrumb-item ">
                    <a class="text-secondary" href="{{ route('seller.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item ">
                    <a class="text-secondary" href="{{ route('seller.showorder.fordelete') }}"> Seller Delete Manage Order</a>
                </li>
                <li class="breadcrumb-item text-primary">Manage Order</li>
            </ol>
            <!-- Icon Cards-->
            <div class="container">
                <div class="row my-2">
                    <div class="col-md-12">
                        <a type="button" href="{{ route('seller.showorder.fordelete') }}"
                            class="btn btn-primary float-right"><i class="fa fa-times"></i> Close</a>
                    </div>
                </div>
                <div class="box_general pb-3">
                    <div class="header_box">
                        <h2 class="d-inline-block">Manage Order: {{ $order['order_number'] }}</h2>
                    </div>

                    <div class="list_general order mt-3">
                        <div class="row">
                            <div class="col-md-12">

                                <h4>Order Status: {!! getOrderStatusWithHtml($order['order_status']) !!}</h4>

                                <ul class="booking_list">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <tr>
                                            <td>
                                                <li><strong>Restaurant Name :</strong>
                                                    {{ $order['restaurant']['restaurantname'] }}
                                                </li>
                                            </td>
                                            <td>
                                                <li><strong>Customer :</strong> {{ $order['customerAddress']['name'] }}
                                                </li>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <li><strong>Address:</strong>
                                                    {{ $order['customerAddress']['address_register'] }}</li>
                                            </td>
                                            <td>
                                                <li><strong>Phone :</strong>
                                                    {{ $order['customerAddress']['phone_number'] }}
                                                </li>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <li><strong>Postocde & City:</strong>
                                                    {{ $order['customerAddress']['postcode_register'] }}
                                                    {{ $order['customerAddress']['city_register'] }}</li>
                                            </td>
                                            <td>
                                                <li>
                                                    <strong>Transaction Id :</strong>
                                                    {{ $order['transaction_id'] ?? 'N/A' }}
                                                </li>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <li><strong>Payment Type:</strong>
                                                    {{ displayPaymentType($order['payment_type']) }}
                                                </li>
                                            </td>
                                            <td>
                                                <li><strong>Delivery Type:</strong>
                                                    {{ displayOrderType($order['order_type']) }}</li>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <li><strong>Order Date & Time :</strong>
                                                    {{ $order['order_date'] ?? 'N/A' }}</li>

                                            </td>
                                            <td>
                                                @if ($order['order_type'] == 'is_delivery')
                                                    <li><strong>Requested Delivery Date:</strong>
                                                        {{ $order['delivery_date'] ?? 'N/A' }}</li>
                                                    <li><strong>Requested Delivery Time:</strong>
                                                        {{ $order['order_time'] ?? 'N/A' }}</li>
                                                @elseif($order['order_type'] == 'is_takeaway')
                                                    <li><strong>Requested Pickup Date:</strong>
                                                        {{ $order['pickup_date'] ?? 'N/A' }}</li>
                                                    <li><strong>Requested Pickup Time:</strong>
                                                        {{ $order['order_time'] ?? 'N/A' }}</li>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <li><strong>Note:</strong> {{ $order['notes'] ?? 'N/A' }}</li>
                                            </td>

                                            @if ($order['invoice_no'] != null && $order['invoice_no'] != '0')
                                                <td>
                                                    <li><strong>Invoice No:</strong> {{ $order['invoice_no'] ?? 'N/A' }}
                                                    </li>
                                                </td>
                                            @endif
                                        </tr>
                                        <tr>
                                            @if ($order['cancelled_date'] != null && $order['cancelled_date'] != '0')
                                                <td>
                                                    <li><strong>Cancelled Date:</strong>
                                                        {{ $order['cancelled_date'] ?? 'N/A' }}
                                                    </li>
                                                </td>
                                            @endif


                                            @if ($order['cancelled_by'] != null && $order['cancelled_by'] != '0')
                                                <td>
                                                    <li><strong>Cancelled By:</strong>
                                                        {{ $order['cancelled_by'] ?? 'N/A' }}
                                                    </li>
                                                </td>
                                            @endif
                                        </tr>
                                        <tr>
                                            @if ($order['cancelled_reason'] != null && $order['cancelled_reason'] != '0')
                                                <td>
                                                    <li><strong>Cancelled Reason:</strong>
                                                        {{ $order['cancelled_reason'] ?? 'N/A' }}
                                                    </li>
                                                </td>
                                            @endif

                                            @if ($order['return_date'] != null && $order['return_date'] != '0')
                                                <td>
                                                    <li><strong>Cancelled Reason:</strong>
                                                        {{ $order['return_date'] ?? 'N/A' }}
                                                    </li>
                                                </td>
                                            @endif
                                        </tr>
                                        <tr>
                                            @if ($order['return_reason'] != null && $order['return_reason'] != '0')
                                                <td>
                                                    <li><strong>Cancelled Reason:</strong>
                                                        {{ $order['return_reason'] ?? 'N/A' }}
                                                    </li>
                                                </td>
                                            @endif
                                        </tr>
                                    </table>
                                </ul>
                            </div>

                        </div>
                    </div>
                    <hr>
                    <h5>Order detail</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Item ID</th>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Price(EUR)</th>
                                    <th>Total</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order['orderItems'] as $orderItem)
                                    <tr>
                                        <td>{{ $orderItem['product_id'] }}</td>
                                        <td>{{ $orderItem['productname'] }}</td>
                                        <td>{{ $orderItem['qty'] }}</td>
                                        <td>{{ $orderItem['price'] }}</td>
                                        <td>{{ $orderItem['qty'] * $orderItem['price'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row justify-content-end total_order">
                        <div class="col-xl-3 col-lg-4 col-md-5">
                            <ul>
                                @if ($order['coupon_discount_amount'] != null && $order['coupon_discount_amount'] != '0')
                                    <li>
                                        <span>Coupon Discount:</span>{{ $order['currency'] }}
                                        {{ $order['coupon_discount_amount'] }}
                                    </li>
                                @endif
                                @if ($order['gift_card_amount'] != null && $order['gift_card_amount'] != '0')
                                    <li>
                                        <span>Gift Card Amount :</span>
                                        {{ $order['currency'] }}
                                        {{ $order['gift_card_amount'] }}
                                    </li>
                                @endif
                                @if ($order['tax'] != null && $order['tax'] != '0')
                                    <li>
                                        <span>Tax :</span>
                                        {{ $order['currency'] }}
                                        {{ $order['tax'] }}
                                    </li>
                                @endif
                                <li>
                                    <span>Discount:</span>{{ $order['currency'] }}
                                    {{ $order['order_type_discount_amount'] != null || $order['coupon_discount_amount'] != null
                                        ? $order['order_type_discount_amount'] + $order['coupon_discount_amount']
                                        : 0 }}
                                </li>
                                <li>
                                    <span>Subtotal</span>{{ $order['currency'] }} {{ $order['original_amount'] }}
                                </li>
                                <li>
                                    <span>Delivery Fee</span> FREE
                                </li>
                                <li>
                                    <span>Total</span>{{ $order['currency'] }} {{ $order['amount'] }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
