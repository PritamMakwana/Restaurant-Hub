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
                                <h3>{{ __('msg.remove_userAc') }}</h3>
                            </div>
                        </div>
                        <!-- /head -->
                        <form method="POST" action="{{ route('request.useraccount.delete') }}"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="main ">
                                <div class="row">
                                    <div class="mb-4 col-md-6">
                                        <label class="info-title"
                                            for="name">{{ __('msg.remove_user_name') }}<span>*</span></label>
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

                                    <div class="row">

                                        <div class="mb-6 col-md-12">
                                            <p>{{ __('msg.remove_userAC_message') }}</p>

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
@endsection
