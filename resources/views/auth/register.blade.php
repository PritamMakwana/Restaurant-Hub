@extends('frontend.main_master')
@push('styles')
    <link href="{{ asset('frontend/assets/css/booking-sign_up.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">

    <style>
        .form-group {
            position: relative;
        }

        .form-group .icon {
            position: absolute;
            top: 50% !important;

        }
    </style>
@endpush
@section('content')
    <main class="bg_gray pattern">

        <div class="container margin_60_40">
            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <div class="sign_up">
                        <div class="head">
                            <div class="title">
                                <h3>{{ __('msg.signup') }}</h3>
                            </div>
                        </div>
                        <!-- /head -->
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            <div class="main">
                                {{-- <a href="#0" class="social_bt facebook">Sign In with Facebook</a>
                                <a href="{{ route('login.google') }}" class="social_bt google">Sign In with Google</a>
                                <div class="divider"><span>Or</span></div> --}}
                                <div class="form-group">
                                    <label class="info-title" for="name">{{ __('msg.reg_name') }}<span>*</span></label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name') }}"
                                        id="name" required>
                                    <i class="icon icon-user_2"></i>
                                    @error('name')
                                        <span class="text-danger" role="alert">
                                            <strong> {{ $message }} </strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>{{ __('msg.reg_email') }}<span>*</span></label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email') }}"
                                        id="email" required>
                                    <i class="icon icon_mail_alt"></i>
                                    @error('email')
                                        <span class="text-danger" role="alert">
                                            <strong> {{ $message }} </strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>{{ __('msg.reg_password') }}<span>*</span></label>
                                    <input type="password" class="form-control" name="password" id="password" required
                                        autocomplete="new-password">
                                    <i class="icon icon_lock_alt"></i>
                                    @error('password')
                                        <span class="text-danger" role="alert">
                                            <strong> {{ $message }} </strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>{{ __('msg.pw_confirmation') }}<span>*</span></label>
                                    <input type="password" class="form-control" name="password_confirmation"
                                        id="password_confirmation" required>
                                    <i class="icon icon_lock_alt"></i>
                                    @error('password_confirmation')
                                        <span class="text-danger" role="alert">
                                            <strong> {{ $message }} </strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group" style="width: 100%!important">
                                    <label>{{ __('msg.reg_phone') }}</label>
                                    <br>
                                    <input type="tel" class="form-control custom-phone-input" id="phone"
                                        name="phone" value="{{ old('phone') }}" required>

                                    <i class="icon icon_mobile"></i>
                                    @error('phone')
                                        <span class="text-danger" role="alert">
                                            <strong> {{ $message }} </strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label>{{ __('msg.reg_address') }}<span>*</span></label>
                                    <input type="text" class="form-control" name="address_register"
                                        value="{{ old('address_register') }}" id="address_register" required>
                                    <i class="icon icon_house_alt"></i>
                                    @error('address_register')
                                        <span class="text-danger" role="alert">
                                            <strong> {{ $message }} </strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-lg-12">

                                    </div>
                                </div>
                                <div class="row add_bottom_15">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('msg.reg_postcode') }}<span>*</span></label>
                                            <input type="text" value="{{ old('postcode_register') }}"
                                                class="form-control" name="postcode_register" id="postcode_register"
                                                required>
                                            <i class="icon icon_house_alt"></i>
                                        </div>
                                        @error('postcode_register')
                                            <span class="text-danger" role="alert">
                                                <strong> {{ $message }} </strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>{{ __('msg.reg_city') }}<span>*</span></label>
                                            <input type="text" value="{{ old('city_register') }}" class="form-control"
                                                name="city_register" id="city_register" required>
                                            <i class="icon icon_building"></i>
                                            @error('city_register')
                                                <span class="text-danger" role="alert">
                                                    <strong> {{ $message }} </strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <input type="hidden" value="" name="device_token">
                                </div>
                                <!-- Add Referral Code Input Field -->
                                <div class="form-group">
                                    <label> {{ __('msg.refferal_code') }}</label>
                                    <input type="text" class="form-control" name="referral_code"
                                        value="{{ old('referral_code') }}" id="referral_code">
                                    <i class="icon icon_user_2"></i>
                                </div>
                            </div>
                            <div class="text-center">
                                <button type="submit" value="Sign up"
                                    class="btn_1 full-width mb_5">{{ __('msg.signup') }}</button>
                                {{ __('msg.already_login') }} <a href="{{ route('login') }}">{{ __('msg.signin') }}</a>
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
        <!-- /container -->

    </main>
    <!-- /main -->

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
    <script>
        var phone_number = window.intlTelInput(document.querySelector(".custom-phone-input"), {
            separateDialCode: true,
            hiddenInput: "full",
            initialCountry: "auto",
            geoIpLookup: callback => {
                fetch("https://ipapi.co/json")
                    .then(res => res.json())
                    .then(data => callback(data.country_code))
                    .catch(() => callback("us"));
            },
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
        });

        $("form").submit(function() {
            var fullNumber = phone_number.getNumber(intlTelInputUtils.numberFormat.E164);
            $("input[name='phone']").val(fullNumber);

        });
    </script>
@endsection
