@extends('frontend.main_master')
@push('styles')
    <link href="{{ asset('frontend/assets/css/booking-sign_up.css') }}" rel="stylesheet">
@endpush
@section('content')
    <main class="bg_gray pattern my-5 become-rider pt-md-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="sign_up">
                        <div class="head">
                            <div class="title">
                                <h3>{{ __('msg.be_rider') }}</h3>
                            </div>
                        </div>
                        <!-- /head -->
                        <form method="POST" action="{{ route('become.rider.register') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="main ">
                                <div class="row">
                                    <div class="mb-4 col-md-6">
                                        <label class="info-title"
                                            for="name">{{ __('msg.full_name') }}<span>*</span></label>
                                        <input type="text" class="form-control" name="name" id="name" required>

                                        @error('name')
                                            <span class="text-danger" role="alert">
                                                <strong> {{ $message }} </strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="mb-4 col-md-6">
                                        <label>{{ __('msg.email') }}<span>*</span></label>
                                        <input type="email" class="form-control" name="email" id="email" required>

                                        @error('email')
                                            <span class="text-danger" role="alert">
                                                <strong> {{ $message }} </strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="mb-4 col-md-6">
                                        <label>{{ __('msg.phone_number') }}</label>
                                        <input type="text" class="form-control" name="phone" id="phone">

                                        @error('phone')
                                            <span class="text-danger" role="alert">
                                                <strong> {{ $message }} </strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="mb-4 col-md-6">
                                        <label>{{ __('msg.address') }}<span></span></label>
                                        <input type="text" class="form-control" name="address" id="address">

                                        @error('address_register')
                                            <span class="text-danger" role="alert">
                                                <strong> {{ $message }} </strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">

                                    </div>
                                </div>
                                <div class="row add_bottom_15">
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label>{{ __('msg.upload_license') }}<span></span></label>
                                            <input type="file" class="form-control" name="license" id="license">

                                        </div>

                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-4">
                                            <label>{{ __('msg.select_restaurant') }}<span></span></label>
                                            <select name="restaurant_id[]" class="form-select restaurant_select"
                                                aria-label="multiple select example" id="restaurant" multiple>
                                                @foreach ($restaurants as $restaurant)
                                                    <option value="{{ $restaurant->id }}">
                                                        {{ $restaurant->restaurantname }} ({{ $restaurant->address }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="submit" value="Sign up"
                                        class="btn_1 full-width mb_5">{{ __('msg.submit') }}</button>

                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /box_booking -->
                </div>
                <!-- /col -->

            </div>
            <!-- /row -->
        </div>
    </main>

    @push('scripts')
        <script>
            $("#restaurant").multiselect({

                buttonClass: ' form-control text-start',
                buttonWidth: '100%',
                includeSelectAllOption: false,
                nonSelectedText: '{{ __('msg.choose_restaurant') }}',
                maxHeight: 600,
            });
        </script>
    @endpush
@endsection
