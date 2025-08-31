@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-3">
            @if (Session::has('error'))
                <div class="alert alert-success" role="alert">
                    {{ session::get('error') }}
                </div>
            @endif

            <!-- Send Food Preparation Time Notification Modal -->
            <div class="modal fade" id="orderNotificationModal" tabindex="-1" role="dialog"
                aria-labelledby="orderNotificationModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <form id="orderNotificationForm" method="POST"
                            action="{{ route('admin.send.food.preparation.time.notification', $order['id']) }}">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title" id="orderNotificationModalLabel">Send Food Preparation Time
                                    Notification</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="time-select">Delivery Select Time:</label>
                                    <select id="time-select" class="form-control" name="time"></select>
                                </div>
                                <div class="form-group">
                                    <p>Customer Name: {{ $order['customerAddress']['name'] }}</p>
                                    <p>Customer Email: {{ $customer_email }}</p>
                                </div>
                                <!-- Hidden fields for customer name and email -->
                                <input type="hidden" name="customer_email" value="{{ $customer_email }}">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Send Notification</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Manage Order</li>
            </ol>
            <!-- Icon Cards-->
            <div class="container">
                <div class="row my-2">
                    <div class="col-md-12">
                        <button type="button" onClick="javascript:window.close('','_parent','');"
                            class="btn btn-primary float-right"><i class="fa fa-times"></i> Close</a>
                    </div>
                </div>
                <div class="box_general pb-3">
                    <div class="header_box">
                        <h2 class="d-inline-block">Manage Order: {{ $order['order_number'] }}</h2>
                    </div>

                    <div class="col-md-12">
                        @if ($order['order_status'] == 'order_placed')
                            <button type="button" data-action="order_processing"
                                class="btn btn-success m-1 order-status-change"><i class="fa fa-check"></i> Accept
                                Order</button>
                            <button type="button" data-action="order_cancelled"
                                class="btn btn-danger m-1 order-status-change"><i class="fa fa-times"></i> Cancel
                                Order</button>
                        @endif
                    </div>


                    <div class="list_general order mt-3">
                        <div class="row">
                            <div class="col-md-12">

                                <h4>Order Status: {!! getOrderStatusWithHtml($order['order_status']) !!}</h4>

                                @haveaccess('admin.send.food.preparation.time.notification')
                                    <button type="button" class="btn btn-info btn-sm m-1" data-toggle="modal"
                                        data-target="#orderNotificationModal">
                                        <i class="fa fa-envelope"></i> Food Preparation Time Notification
                                    </button>
                                @endhaveaccess
                                <h6 class="text-success my-1">Restaurant Name : {{ $order['restaurant']['restaurantname'] }}
                                </h6>

                                <ul class="booking_list">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <tr>
                                            <td>
                                                <li><strong>Customer :</strong> {{ $order['customerAddress']['name'] }}</li>
                                            </td>
                                            <td>
                                                <li><strong>Phone :</strong> {{ $order['customerAddress']['phone_number'] }}
                                                </li>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <li><strong>Address:</strong>
                                                    {{ $order['customerAddress']['address_register'] }}</li>
                                            </td>
                                            <td>
                                                <li><strong>Postocde & City:</strong>
                                                    {{ $order['customerAddress']['postcode_register'] }}
                                                    {{ $order['customerAddress']['city_register'] }}</li>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <li><strong>Payment Type:</strong>
                                                    {{ displayPaymentType($order['payment_type']) }}</li>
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
                                            <td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <li><strong>Note:</strong> {{ $order['notes'] ?? 'N/A' }}</li>
                                            </td>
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
                                        <td>{{ $orderItem['price'] / $orderItem['qty'] }}</td>
                                        <td>{{ $orderItem['price'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="row justify-content-end total_order">
                        <div class="col-xl-3 col-lg-4 col-md-5">
                            <ul>
                                <li>
                                    <span>Subtotal</span>{{ $order['currency'] }} {{ $order['original_amount'] }}
                                </li>
                                @if ($order['delivery_charge'] != null && $order['delivery_charge'] != '0')
                                    <li>
                                        <span>Delivery Fee:</span>{{ $order['currency'] }}
                                        {{ $order['delivery_charge'] }}
                                    </li>
                                @else
                                    <li>
                                        <span>Delivery Fee</span> FREE
                                    </li>
                                @endif

                                @if ($order['gift_card_amount'] != null && $order['gift_card_amount'] != '0')
                                    <li>
                                        <span>Gift Card Discount:</span>{{ $order['currency'] }}
                                        {{ $order['gift_card_amount'] }}
                                    </li>
                                @endif

                                @if ($order['coupon_discount_amount'] != null && $order['coupon_discount_amount'] != '0')
                                    <li>
                                        <span>Coupon Discount:</span>{{ $order['currency'] }}
                                        {{ $order['coupon_discount_amount'] }}
                                    </li>
                                @endif
                                <li>
                                    <span>Discount:</span>{{ $order['currency'] }}
                                    {{ $order['order_type_discount_amount'] }}
                                    {{-- {{ $order['order_type_discount_amount'] != null || $order['coupon_discount_amount'] != null
                                        ? $order['order_type_discount_amount'] + $order['coupon_discount_amount']
                                        : 0 }} --}}
                                </li>
                                <li>
                                    <span>Total</span>{{ $order['currency'] }} {{ $order['amount'] }}
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- /total_order-->
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
@push('scripts')
    @if ($order['order_status'] == 'order_placed')
        <script>
            $(document).on('click', '.order-status-change', function() {
                var thisBtn = $(this);
                var originalHtml = thisBtn.html();
                console.log(originalHtml);
                Swal.fire({
                    title: $(this).text() + '?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes',
                    icon: 'info',
                }).then((result) => {
                    if (result.isConfirmed) {
                        thisBtn.html(`
                <span class="spinner-border spinner-border-sm" id="orderStatusSpinner" role="status"></span> Wait...
                `);
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('admin.manage.order.update', $order['id']) }}",
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content'),
                                action: $(this).data('action'),
                            },
                            success: function(data) {
                                if (data.success == true) {
                                    thisBtn.html(originalHtml);
                                    Swal.fire({
                                        title: data.message,
                                        icon: 'success'
                                    }).then(function() {
                                        location.reload();
                                    })
                                }
                            },
                            error: function(data) {
                                thisBtn.html(originalHtml);
                                Swal.fire({
                                    title: data.responseJSON.message,
                                    icon: 'error'
                                }).then(function() {
                                    location.reload();
                                })
                            }
                        });
                    }
                })
            })
        </script>
    @endif

    <script>
        //time option show 
        function formatTime(date) {
            const hours = date.getHours();
            const minutes = date.getMinutes();
            const ampm = hours >= 12 ? 'PM' : 'AM';
            const formattedHours = hours % 12 || 12;
            const formattedMinutes = minutes < 10 ? '0' + minutes : minutes;
            return `${formattedHours}:${formattedMinutes} ${ampm}`;
        }

        function generateTimeOptions() {

            const preparationTime = "{{ $order['restaurant']['preparationtime'] }}";

            const preparationTimeNumber = preparationTime.replace(/\s.*$/, '');
            const match = parseInt(preparationTimeNumber, 10);
            const timeSelect = document.getElementById('time-select');
            const now = new Date();
            now.setMinutes((now.getMinutes() / match) * match);
            now.setSeconds(0);
            now.setMilliseconds(0);

            const midnight = new Date();
            midnight.setHours(24, 0, 0, 0); // Set time to midnight (12:00 AM)

            while (now < midnight) {
                const option = document.createElement('option');
                option.value = formatTime(now);
                option.text = formatTime(now);
                timeSelect.appendChild(option);
                now.setMinutes(now.getMinutes() + match);
            }
        }

        generateTimeOptions();
    </script>
@endpush
