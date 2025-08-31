@extends('admin.admin_master')
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <link href="https://cdn.datatables.net/buttons/2.3.4/css/buttons.dataTables.min.css" rel="stylesheet">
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
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-3">
            @if (Session::has('error'))
                <div class="alert alert-success" role="alert">
                    {{ session::get('error') }}
                </div>
            @endif
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">All Orders</li>
            </ol>
            <!-- Icon Cards-->
            <div class="container-fluid">
                <div class="row my-2">
                    <div class="col-md-12 d-flex justify-content-end">
                        @if ($hasNotificationAlert && $orderNotification == '1')
                            <a href="{{ route('admin.mark.read.notifications.alert') }}" id="currentOrderAlerts"
                                class="btn btn-danger mr-2">Stop
                                Current Order Alert</a>
                        @endif
                        <button id="orderAlertsButton" data-action="{{ $orderNotification == '0' ? 'start' : 'stop' }}"
                            type="button"
                            class="btn {{ $orderNotification == '0' ? 'btn-primary' : 'btn-danger' }} ">{{ $orderNotification == '0' ? 'Get Order Alerts' : 'Stop Order Alerts' }}</button>
                    </div>
                </div>
                <div class="card mb-3">
                    <div class="card-header">
                        <i class="fa fa-table"></i> Your Orders
                        <span class="font-weight-bold float-right text-danger"><small>Total Comission: </small> EUR <label
                                class="total-comission-placeholder">{{ $totalComission }}</label></span>
                    </div>
                    <div class="card-body">
                        <table class="table text-nowrap table-bordered" id="ordersTable">
                            <thead>
                                <tr>
                                    <th>Order Number</th>
                                    <th>Status</th>
                                    <th>Customer</th>
                                    <th>Customer Phone</th>
                                    <th>Restaurant Name</th>
                                    <th>Res. Phone</th>
                                    <th>Date</th>
                                    <th>Amount(€)</th>
                                    <th>Action</th>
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
    <audio style="display: none;" id="myAudio" controls>
        <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3" type="audio/mp3">
        Your browser does not support the audio element.
    </audio>
    <!-- New Order Alert Modal -->
    <div class="modal" id="newOrderAlertModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">New Order Received</h5>
                    <button type="button" class="close closeOrderAlert" data-dismiss="modal" aria-label="Close">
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
                    <button type="button" class="btn btn-secondary closeOrderAlert" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Toast Message -->
    <div id="toastContainer" style="position: fixed; top: 50px; right: 10px; z-index: 9999; float: right;">
    </div>
    <div id="customSortingHtml" class="d-none">
        @foreach ($sellers as $seller)
            <option value="{{ $seller['id'] }}">{{ $seller['name'] }}</option>
        @endforeach
    </div>
    <div id="customSortingHtmlRestaurant" class="d-none">
        @if (isset($restaurants))
            @foreach ($restaurants as $restaurant)
                <option value="{{ $restaurant['id'] }}">{{ $restaurant['restaurantname'] }}</option>
            @endforeach
        @endif
    </div>
@endsection
@push('scripts')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/vendor/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap4.js') }}"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.1.0/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/2.1.0/js/buttons.print.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script>
        $(document).ready(function() {

            var ordersTable = $('#ordersTable').DataTable({
                dom: "<'row'<'col-sm-12 mb-2'B>>" +
                    "<'row'<'col-sm-12 col-md-2'l><'col-sm-12 col-md-6'<'toolbar'>><'col-sm-12 col-md-2'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                buttons: [{
                        extend: 'excelHtml5',
                        text: 'Excel',

                    },
                    {
                        extend: 'csvHtml5',
                        text: 'CSV',

                    },
                    {
                        extend: 'pdfHtml5',
                        text: 'PDF',

                    },
                ],
                responsive: true,
                processing: true,
                serverSide: true,
                scrollX: true,
                ajax: {
                    method: 'POST',
                    url: "{{ route('admin.manage.orders.datatable') }}",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    dataType: "JSON",
                },
                columns: getDatatableColumns(),
            });

            $('div.toolbar').html(
                '<div class="row ml-3"> <div class="col-md-3"> <select name="seller_sorting" class="form-control custom-sorting"> <option selected disabled>Sort By Seller</option> ' +
                $('#customSortingHtml').html() +
                ' </select> </div> <div class="col-md-3"> <select name="restaurant_sorting" class="form-control custom-sorting"> <option selected disabled>Sort By Restaurant</option>' +
                $('#customSortingHtmlRestaurant').html() +
                ' </select> </div> <div class="col-md-2"> <select name="day_sorting" class="form-control custom-sorting"> <option selected disabled>Sort By Day</option> <option value="daily">Daily</option> <option value="weekly">Weekly</option> <option value="monthly">Monthly</option> <option value="all">All</option> </select> </div> <div class="col-md-3"> <input type="text" class="form-control" name="daterange" /> </div> </div>'
            );
        });
        $(document).on('change', '.custom-sorting', function() {
            var filters = getCustomFilterValues();
            $("#ordersTable").dataTable().fnDestroy();
            $('#ordersTable').DataTable({
                dom: "<'row'<'col-sm-12 col-md-2'l><'col-sm-12 col-md-6'<'toolbar'>><'col-sm-12 col-md-2'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                responsive: true,
                processing: true,
                serverSide: true,
                scrollX: true,
                ajax: {
                    method: 'POST',
                    url: "{{ route('admin.manage.orders.datatable') }}",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        filters: filters,
                    },
                    dataType: "JSON",
                },
                columns: getDatatableColumns(),
            });
            $('div.toolbar').html(
                '<div class="row ml-3"> <div class="col-md-3"> <select name="seller_sorting" class="form-control custom-sorting"> <option selected disabled>Sort By Seller</option> ' +
                $('#customSortingHtml').html() +
                ' </select> </div> <div class="col-md-3"> <select name="restaurant_sorting" class="form-control custom-sorting"> <option selected disabled>Sort By Restaurant</option>' +
                $('#customSortingHtmlRestaurant').html() +
                ' </select> </div> <div class="col-md-2"> <select name="day_sorting" class="form-control custom-sorting"> <option selected disabled>Sort By Day</option> <option value="daily">Daily</option> <option value="weekly">Weekly</option> <option value="monthly">Monthly</option> <option value="all">All</option> </select> </div> <div class="col-md-3"> <input type="text" class="form-control" name="daterange" /> </div> </div>'
            );
            getTotalComission(filters);
            setCustomFilterValues(filters);
            $('input[name="daterange"]').daterangepicker();
        });

        function getTotalComission(filters) {
            $.ajax({
                type: 'POST',
                url: "{{ route('admin.orders.getcomission') }}",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    filters: filters,
                },
                success: function(data) {
                    $('.total-comission-placeholder').html(data.comission);
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        function getCustomFilterValues() {
            return {
                seller_sorting: $('select[name="seller_sorting"]').val(),
                restaurant_sorting: $('select[name="restaurant_sorting"]').val(),
                day_sorting: $('select[name="day_sorting"]').val()
            };
        }

        function setCustomFilterValues(filters) {
            (filters.seller_sorting != null) ? $('select[name="seller_sorting"]').val(filters.seller_sorting): '';
            (filters.restaurant_sorting != null) ? $('select[name="restaurant_sorting"]').val(filters.restaurant_sorting):
                '';
            (filters.day_sorting != null) ? $('select[name="day_sorting"]').val(filters.day_sorting): '';
        }

        function getDatatableColumns() {
            return [{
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
                    data: 'restaurant.restaurantname',
                    name: 'restaurant_name'
                },
                {
                    data: 'restaurant.phone',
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
            ];
        }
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
                url: "{{ route('admin.order.notification.change') }}",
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
                    url: "{{ route('admin.realtime.orders.stream') }}",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    dataType: 'JSON',
                    success: function(data) {
                        console.log(data);
                        console.log("Order placeddddddddddddddd");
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
            console.log(data.data.length);
            if (data.data.length <= 0) {
                return true;
            }
            $('#newOrderAlertModal').modal('show');
            console.log("modal open");
            document.getElementById('myAudio').play();
            $(data.data).each(function(key, value) {
                // var toastHtml = '<div class="toast notification-toast" id="' + value.id + '"' +
                //     ' role="alert" aria-live="assertive" aria-atomic="true" data-autohide="false"> <div class="toast-header"> <i class="fa fa-fw fa-shopping-basket mr-1"></i> <strong class="mr-auto">New Order!</strong> <button type="button" class="ml-2 mb-1 close" data-dismiss="toast" aria-label="Close"> <span aria-hidden="true">&times;</span> </button> </div> <div class="toast-body"> You Received a New Order! </div> </div>';
                // $('#toastContainer').append(toastHtml);
                // $('#' + value.id).toast('show');
            });
            $('#ordersTable').DataTable().ajax.reload();
        }
        $('.closeOrderAlert').click(function() {
            var notificationPlayer = document.getElementById('myAudio');
            notificationPlayer.pause();
            // notificationPlayer.currentTime = 0;
            $('#newOrderAlertModal').modal('hide');
        })
    </script>
    <script>
        $(document).ready(function() {
            $('input[name="daterange"]').daterangepicker();
        });
        $(document).ready(function() {
            $('input[name="daterange"]').on('apply.daterangepicker', function(ev, picker) {
                var startDate = picker.startDate.format('YYYY-MM-DD');
                var endDate = picker.endDate.format('YYYY-MM-DD');
                var filters = getCustomFilterValues();
                $("#ordersTable").dataTable().fnDestroy();
                $('#ordersTable').DataTable({
                    dom: "<'row'<'col-sm-12 col-md-2'l><'col-sm-12 col-md-6'<'toolbar'>><'col-sm-12 col-md-2'f>>" +
                        "<'row'<'col-sm-12'tr>>" +
                        "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
                    responsive: true,
                    processing: true,
                    serverSide: true,
                    scrollX: true,
                    ajax: {
                        method: 'POST',
                        url: "{{ route('admin.manage.orders.datatable') }}",
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                            filters: filters,
                            date_range: {
                                start_date: startDate,
                                end_date: endDate
                            }
                        },
                        dataType: "JSON",
                    },
                    columns: getDatatableColumns(),
                });
                $('div.toolbar').html(
                    '<div class="row ml-3"> <div class="col-md-3"> <select name="seller_sorting" class="form-control custom-sorting"> <option selected disabled>Sort By Seller</option> ' +
                    $('#customSortingHtml').html() +
                    ' </select> </div> <div class="col-md-3"> <select name="restaurant_sorting" class="form-control custom-sorting"> <option selected disabled>Sort By Restaurant</option>' +
                    $('#customSortingHtmlRestaurant').html() +
                    ' </select> </div> <div class="col-md-3"> <select name="day_sorting" class="form-control custom-sorting"> <option selected disabled>Sort By Day</option> <option value="daily">Daily</option> <option value="weekly">Weekly</option> <option value="monthly">Monthly</option> <option value="all">All</option> </select> </div> <div class="col-md-3"> <input type="text" class="form-control" name="daterange" /> </div> </div>'
                );
                getTotalComission(filters);
                setCustomFilterValues(filters);
                $('input[name="daterange"]').daterangepicker();
            })
        })
    </script>
@endpush
