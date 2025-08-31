@extends('frontend.main_master')
@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible face show" role="alert">
            <strong> {{ session('success') }} </strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


    <main class="bg_gray pattern">

        <div id="sign-in-dialog">

            <div class="container margin_60_40">
                <div class="row justify-content-center">
                    <div class="modal_header" style="left: 0px;">
                        <h3 style="text-align:center">Register as Restaurant Representative</h3>
                    </div>
                    <form action="{{ route('restaurant-representatives.register.post.register') }}" method="post"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="sign-in-wrapper">

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" placeholder="Full Name" value="{{ old('name') }}">
                                <i class="fas fa-user"></i>
                                @error('name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" placeholder="Email" value="{{ old('email') }}">
                                <i class="icon_mail_alt"></i>
                                @error('email')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                    name="password" placeholder="Password">
                                @error('password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <i class="icon_lock"></i>
                            </div>

                            <div class="form-group">
                                <label>Mobile Number</label>
                                <input type="text" class="form-control @error('mobile_number') is-invalid @enderror"
                                    name="mobile_number" placeholder="+1 99999 88888" value="{{ old('mobile_number') }}">
                                @error('mobile_number')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <i class="icon_phone"></i>
                            </div>

                            <div class="form-group">
                                <label>Bank Name</label>
                                <input type="text" class="form-control @error('bank_name') is-invalid @enderror"
                                    name="bank_name" placeholder="XYZ Bank" value="{{ old('bank_name') }}">
                                @error('bank_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <i class="icon_check_alt2"></i>
                            </div>

                            <div class="form-group">
                                <label>Bank Account Number</label>
                                <input type="text"
                                    class="form-control @error('bank_account_number') is-invalid @enderror"
                                    name="bank_account_number" placeholder="23123456789"
                                    value="{{ old('bank_account_number') }}">
                                @error('bank_account_number')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                                <i class="icon_document_alt"></i>
                            </div>

                            <div class="form-group">
                                <label>User Photo (optional)</label>
                                <input type="file" class="@error('photo') is-invalid @enderror" name="photo">
                                @error('photo')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="text-center">
                                <button type="submit" value="Log In" class="btn_1 full-width mb_5">Sign Up </button>
                                Already have an Account ?
                                <a class="registration"href="{{ route('restaurant-representatives.login') }}">Sign
                                    In</a><br>
                            </div>
                        </div>
                        <!--form -->
                </div>
            </div>
        </div>
        <!-- /container -->
    </main>
@endsection
