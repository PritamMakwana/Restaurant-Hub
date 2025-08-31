@extends('frontend.main_master')
@push('styles')
    <link href="{{ asset('frontend/assets/css/booking-sign_up.css') }}" rel="stylesheet">
@endpush
@section('content')
    <main class="bg_gray pattern">
        <div class="container">
            <div class="col-lg-12">
                <main class="bg_gray pattern">
                    <div class="container margin_60_40">
                        <div class="row justify-content-center">
                            <div class="col-lg-4">
                                <div class="box_booking_2">
                                    <div class="head">
                                        <div class="title">
                                            {{ __('msg.thankyou') }}
                                        </div>
                                    </div>
                                    <!-- /head -->
                                    <div class="main">
                                        <div id="confirm">
                                            <div class="icon icon--order-success svg add_bottom_15">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="72" height="72">
                                                    <g fill="none" stroke="#8EC343" stroke-width="2">
                                                        <circle cx="36" cy="36" r="35"
                                                            style="stroke-dasharray:240px, 240px; stroke-dashoffset: 480px;">
                                                        </circle>
                                                        <path d="M17.417,37.778l9.93,9.909l25.444-25.393"
                                                            style="stroke-dasharray:50px, 50px; stroke-dashoffset: 0px;">
                                                        </path>
                                                    </g>
                                                </svg>
                                            </div>
                                            <h3>{{ __('msg.order_confirmed') }}</h3>
                                            <h6>{{ __('msg.confirm_msg') }}</h6>
                                            <button class="btn btn-success">{{ __('msg.view_details') }}</button>
                                            {{-- <h6 class="text-danger">Amount: asdfasdf</h6> --}}
                                            {{-- <table class="table table-bordered">
											<tr>
												<th>Item</th>
												<th>Quantity</th>
											</tr>
											@foreach ($order['orderItems'] as $item)
											<tr>
												<td>{{ $item['productname'] }}</td>
												<td>{{ $item['qty'] }}</td>
											</tr>
											@endforeach
										</table> --}}
                                            {{-- @if (auth()->guard('web')->check())
										<a href="{{ route('user.orders.show') }}">More Order Details</a>
										@endif --}}
                                        </div>
                                    </div>
                                </div>
                                <!-- /box_booking -->
                            </div>
                            <!-- /col -->
                        </div>
                        <!-- /row -->
                    </div>
                    <!-- /container -->

                </main>
                <!-- /main -->

            </div>
        </div>
    </main>
@endsection
