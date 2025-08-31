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
                            <h3>Forgot Password?</h3>
                        </div>
                    </div>
                    <!-- /head -->
                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="main">
                            <h6>Enter E-Mail Address</h6>
                            <div class="form-group">
                                <input type="email" class="form-control" name="email" id="email" required>
                                <i class="icon_mail"></i>
                            </div>
                            @error('email')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            @if(session()->has('status'))
                            <span class="text-danger">{{ session()->get('status') }}</span>
                            @endif
                            <div class="text-center">
                                <button type="submit" value="Log In" class="btn_1 full-width mb_5">Forgot </button>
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