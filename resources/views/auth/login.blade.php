@extends('frontend.main_master')
@push('styles')
    <link href="{{ asset('frontend/assets/css/booking-sign_up.css') }}" rel="stylesheet">
@endpush
@section('content')
    <main class="bg_gray pattern">
        <div class="container margin_60_40">
            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <div class="sign_up">
                        <div class="head">
                            <div class="title">
                                <h3>{{ __('msg.signin') }}</h3>
                            </div>
                        </div>
                        <!-- /head -->
                        <form method="POST" action="{{ isset($guard) ? url($guard . '/login') : route('login') }}">
                            @csrf
                            <div class="main">
                                {{-- <a href="#0" class="social_bt facebook">Sign In with Facebook</a>
                            <a href="{{ route('login.google') }}" class="social_bt google">Sign In with Google</a>
                            <div class="divider"><span>Or</span></div> --}}
                                <div class="form-group">
                                    <input class="form-control" value="{{ old('email') }}" name="email" id="email"
                                        placeholder="{{ __('msg.email') }}">
                                    <i class="icon_mail"></i>
                                </div>
                                <div class="form-group add_bottom_15">
                                    <input class="form-control" placeholder="{{ __('msg.password') }}" id="password"
                                        name="password">
                                    <i class="icon_lock"></i>
                                </div>
                                <div class="clearfix add_bottom_15">
                                    <div class="checkboxes float-start">
                                        <label class="container_check">{{ __('msg.remember_me') }}
                                            <input type="checkbox">
                                            <span class="checkmark"></span>
                                        </label>
                                    </div>
                                    <div class="float-end"><a id="forgot"
                                            href="{{ route('password.request') }}">{{ __('msg.forget_password') }}</a></div>
                                </div>
                                @error('email')
                                    <span style="color: red;">{{ $message }}</span>
                                @enderror
                                <div class="text-center">
                                    <button type="submit" value="Log In"
                                        class="btn_1 full-width mb_5">{{ __('msg.signin') }} </button>
                                    {{ __('msg.not_signup') }} <a
                                        href="{{ route('register') }}">{{ __('msg.signup') }}</a>
                                </div>

                                <div id="forgot_pw">
                                    <div class="form-group">
                                        <label>{{ __('msg.confirm_email') }} </label>
                                        <input type="email" class="form-control" name="email_forgot" id="email_forgot">
                                        <i class="icon_mail_alt"></i>
                                    </div>
                                    <p>{{ __('msg.pw_message') }}</p>
                                    <div class="text-center"><input type="submit" value="Reset Password" class="btn_1">
                                    </div>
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
@endsection
