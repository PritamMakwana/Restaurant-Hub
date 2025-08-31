@extends('seller.seller_master')
@push('styles')
<style>
    .ringing-bell-container {
        margin-bottom: 17px;
        ;
    }

    .ringing-bell {
        font-size: 70px;
        color: red;
        animation: ring 4s .7s ease-in-out infinite;
    }

    @-webkit-keyframes ring {
        0% {
            -webkit-transform: rotateZ(0);
        }

        1% {
            -webkit-transform: rotateZ(30deg);
        }

        3% {
            -webkit-transform: rotateZ(-28deg);
        }

        5% {
            -webkit-transform: rotateZ(34deg);
        }

        7% {
            -webkit-transform: rotateZ(-32deg);
        }

        9% {
            -webkit-transform: rotateZ(30deg);
        }

        11% {
            -webkit-transform: rotateZ(-28deg);
        }

        13% {
            -webkit-transform: rotateZ(26deg);
        }

        15% {
            -webkit-transform: rotateZ(-24deg);
        }

        17% {
            -webkit-transform: rotateZ(22deg);
        }

        19% {
            -webkit-transform: rotateZ(-20deg);
        }

        21% {
            -webkit-transform: rotateZ(18deg);
        }

        23% {
            -webkit-transform: rotateZ(-16deg);
        }

        25% {
            -webkit-transform: rotateZ(14deg);
        }

        27% {
            -webkit-transform: rotateZ(-12deg);
        }

        29% {
            -webkit-transform: rotateZ(10deg);
        }

        31% {
            -webkit-transform: rotateZ(-8deg);
        }

        33% {
            -webkit-transform: rotateZ(6deg);
        }

        35% {
            -webkit-transform: rotateZ(-4deg);
        }

        37% {
            -webkit-transform: rotateZ(2deg);
        }

        39% {
            -webkit-transform: rotateZ(-1deg);
        }

        41% {
            -webkit-transform: rotateZ(1deg);
        }

        43% {
            -webkit-transform: rotateZ(0);
        }

        100% {
            -webkit-transform: rotateZ(0);
        }
    }

    @-moz-keyframes ring {
        0% {
            -moz-transform: rotate(0);
        }

        1% {
            -moz-transform: rotate(30deg);
        }

        3% {
            -moz-transform: rotate(-28deg);
        }

        5% {
            -moz-transform: rotate(34deg);
        }

        7% {
            -moz-transform: rotate(-32deg);
        }

        9% {
            -moz-transform: rotate(30deg);
        }

        11% {
            -moz-transform: rotate(-28deg);
        }

        13% {
            -moz-transform: rotate(26deg);
        }

        15% {
            -moz-transform: rotate(-24deg);
        }

        17% {
            -moz-transform: rotate(22deg);
        }

        19% {
            -moz-transform: rotate(-20deg);
        }

        21% {
            -moz-transform: rotate(18deg);
        }

        23% {
            -moz-transform: rotate(-16deg);
        }

        25% {
            -moz-transform: rotate(14deg);
        }

        27% {
            -moz-transform: rotate(-12deg);
        }

        29% {
            -moz-transform: rotate(10deg);
        }

        31% {
            -moz-transform: rotate(-8deg);
        }

        33% {
            -moz-transform: rotate(6deg);
        }

        35% {
            -moz-transform: rotate(-4deg);
        }

        37% {
            -moz-transform: rotate(2deg);
        }

        39% {
            -moz-transform: rotate(-1deg);
        }

        41% {
            -moz-transform: rotate(1deg);
        }

        43% {
            -moz-transform: rotate(0);
        }

        100% {
            -moz-transform: rotate(0);
        }
    }

    @keyframes ring {
        0% {
            transform: rotate(0);
        }

        1% {
            transform: rotate(30deg);
        }

        3% {
            transform: rotate(-28deg);
        }

        5% {
            transform: rotate(34deg);
        }

        7% {
            transform: rotate(-32deg);
        }

        9% {
            transform: rotate(30deg);
        }

        11% {
            transform: rotate(-28deg);
        }

        13% {
            transform: rotate(26deg);
        }

        15% {
            transform: rotate(-24deg);
        }

        17% {
            transform: rotate(22deg);
        }

        19% {
            transform: rotate(-20deg);
        }

        21% {
            transform: rotate(18deg);
        }

        23% {
            transform: rotate(-16deg);
        }

        25% {
            transform: rotate(14deg);
        }

        27% {
            transform: rotate(-12deg);
        }

        29% {
            transform: rotate(10deg);
        }

        31% {
            transform: rotate(-8deg);
        }

        33% {
            transform: rotate(6deg);
        }

        35% {
            transform: rotate(-4deg);
        }

        37% {
            transform: rotate(2deg);
        }

        39% {
            transform: rotate(-1deg);
        }

        41% {
            transform: rotate(1deg);
        }

        43% {
            transform: rotate(0);
        }

        100% {
            transform: rotate(0);
        }
    }
</style>
@endpush
@section('seller')
<div class="content-wrapper mt-8">
    <div class="container-fluid mt-5">
        @if (Session::has('error'))
        <div class="alert alert-success" role="alert">
            {{ session::get('error') }}
        </div>
        @endif
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('seller.dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">My Orders</li>
        </ol>
        <!-- Icon Cards-->
        <div class="container">
            <div class="row my-2">
                <div class="col-md-12 d-flex justify-content-end">
                    @if ($hasNotificationAlert && $orderNotification == '1')
                    <a href="{{ route('seller.mark.read.notifications.alert') }}" id="currentOrderAlerts" class="btn btn-danger mr-2">Stop
                        Current Order Alert</a>
                    @endif
                    <button id="orderAlertsButton" data-action="{{ $orderNotification == '0' ? 'start' : 'stop' }}" type="button" class="btn {{ $orderNotification == '0' ? 'btn-primary' : 'btn-danger' }} ">{{ $orderNotification == '0' ? 'Get Order Alerts' : 'Stop Order Alerts' }}</button>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header">
                    <i class="fa fa-table"></i> Your Orders
                </div>
                <div class="card-body">
                    <table class="table text-nowrap table-bordered" id="ordersTable">
                        <thead>
                            <tr>
                                <th>Order Number</th>
                                <th>Status</th>
                                <th>Customer</th>
                                <th>Customer Phone</th>
                                <th>Date</th>
                                <th>Amount(€)</th>
                                <th>Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<audio style="display: none" id="myAudio" controls>
    <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3" type="audio/mp3">
    Your browser does not support the audio element.
</audio>
<!-- New Order Alert Modal -->
<div class="modal" id="newOrderAlertModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New Order Received</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <div class="ringing-bell-container">
                    <i class="fa fa-bell ringing-bell"></i>
                </div>
                <span class="h3">You Received a New Order</span>
            </div>
            <div class="modal-footer">
                <button type="button" id="closeOrderAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- Toast Message -->
<div id="toastContainer" style="position: fixed; top: 50px; right: 10px; z-index: 9999; float: right;">
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#ordersTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            scrollX: true,
            ajax: {
                method: 'POST',
                url: "{{ route('seller.manage.orders.datatable') }}",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                },
                dataType: "JSON",
            },
            columns: [{
                    data: 'order_number',
                    name: 'id'
                },
                {
                    data: 'order_status',
                    name: 'order_status'
                },
                {
                    data: 'customer_address.name',
                    name: 'name'
                },
                {
                    data: 'customer_address.phone_number',
                    name: 'phone'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'amount',
                    name: 'amount'
                },
                {
                    data: 'action',
                    name: 'action'
                }
            ],
        });
    });
</script>
<script>
    const orderNotification = '{{ $orderNotification }}';
    if (orderNotification == '1') {
        getNewOrdersFunction(true);
    } else {
        getNewOrdersFunction(false);
    }
    $('#orderAlertsButton').click(function() {
        var action = $(this).data('action')
        if (action == 'start') {
            $(this).removeClass('btn-primary').addClass('btn-danger');
            $(this).html('Stop Order Alerts');
            $(this).data('action', 'stop');
            changeOrderNotification();
            getNewOrdersFunction(true);
        }
        if (action == 'stop') {
            if (confirm('If you stop the alert you will not get the placed order notification alert!')) {
                $(this).removeClass('btn-danger').addClass('btn-primary');
                $(this).html('Get Order Alerts');
                $(this).data('action', 'start');
                changeOrderNotification();
                getNewOrdersFunction(false);
            }
        }
    });


    function changeOrderNotification() {
        $.ajax({
            type: 'POST',
            url: "{{ route('seller.order.notification.change') }}",
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
            },
            dataType: 'JSON',
            success: function(data) {

            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    function getNewOrdersFunction(start) {
        if (!start) {
            return;
        }
        setTimeout(function() {
            $.ajax({
                type: 'POST',
                url: "{{ route('seller.realtime.orders.stream') }}",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                },
                dataType: 'JSON',
                success: function(data) {
                    alertNotification(data);
                },
                error: function(data) {
                    console.log(data);
                }
            });
            if ($('#orderAlertsButton').data('action') == 'stop') {
                getNewOrdersFunction(true);
            }
        }, 5000);
    }

    function alertNotification(data) {
        if (data.data.length <= 0) {
            return true;
        }
        console.log("playing the tone");
        $('#newOrderAlertModal').modal('show');
        document.getElementById('myAudio').play();
        $(data.data).each(function(key, value) {
            var toastHtml = '<div class="toast" id="' + value.id + '"' +
                ' role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false"> <div class="toast-header"> <i class="fa fa-fw fa-shopping-basket mr-1"></i> <strong class="mr-auto">New Order!</strong> <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close"> <span aria-hidden="true">&times;</span> </button> </div> <div class="toast-body"> You Received a New Order! </div> </div>';
            $('#toastContainer').append(toastHtml);
            $('#' + value.id).toast('show');
        });
        $('#ordersTable').DataTable().ajax.reload();
    }
    $('#closeOrderAlert').click(function() {
        var notificationPlayer = document.getElementById('myAudio');
        notificationPlayer.pause();
        notificationPlayer.currentTime = 0;
    })
</script>
@endpush